<template>
    <div>
        <div class="section-content">
            <div class="panel">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-sm-2">
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.unit_id" :options="attributes.unit" label="hr_unit_short_name"
                                    :reduce="hr_unit_short_name => hr_unit_short_name.hr_unit_id"
                                    placeholder="Choose Unit..." id="unit">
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
                                <v-select v-model="fields.buyer_id" :options="attributes.buyer" label="b_name"
                                    :reduce="b_name => b_name.b_id" placeholder="Choose Buyer..." id="buyer">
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
                                <v-select v-model="fields.supplier_id" multiple :options="attributes.supplier"
                                    label="sup_name" :reduce="sup_name => sup_name.sup_id" placeholder="Choose Supplier..."
                                    id="supplier" @input="changeSupplier()">
                                    <template slot="option.sup_id" slot-scope="option">
                                        <div style="display: flex; align-items: baseline">
                                            <p>{{ option.sup_name }}</p>
                                        </div>
                                    </template>
                                </v-select>
                                <label for="supplier">Costing Supplier </label>
                            </div>
                        </div>
                        <div class='col-sm-2 pr-0' v-if="fields.supplier_id">
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.booking_supplier_id" :options="attributes.booking_supplier"
                                    label="sup_name" :reduce="sup_name => sup_name.sup_id" placeholder="Choose Supplier..."
                                    id="supplier">
                                    <template slot="option.sup_id" slot-scope="option">
                                        <div style="display: flex; align-items: baseline">
                                            <p>{{ option.sup_name }}</p>
                                        </div>
                                    </template>
                                </v-select>
                                <label for="supplier">Booking Supplier </label>
                            </div>
                        </div>

                        <!-- <div class='col-sm-105 pr-0' v-if="bookingCatFlag">
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.booking_category" :options="getBookingCategory"
                                    placeholder="Choose Booking category..." id="booking-category"
                                    @input="changeBookingCategory" disabled>

                                </v-select>
                                <label for="booking-category">Category</label>
                            </div>
                        </div> -->
                        <!-- <div class='col-sm-105 pr-0' v-if="bookingPoFlag">
                            <div class="form-group has-float-label has-required mb-0 capitalize">
                                <v-select v-model="fields.po_status" :options="getBookingPo" placeholder="Choose PO Exists..." id="booking-category">

                                </v-select>
                                <label for="po-status">PO Exists </label>
                            </div>
                        </div> -->
                        <div class="col-sm-1">
                            <button type="button" class="btn btn-outline-success btn-md" @click="bookingFilter()"><i
                                    class="fa fa-search"></i> </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- search load modal -->
        <div class="modal right fade" id="right_modal_common" tabindex="-1" role="dialog"
            aria-labelledby="right_modal_common">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row w-100">
                            <div class="col-md-7 d-flex">
                                <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top"
                                    title="" data-original-title="Back to Report">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common">
                                    Choose Tracking Item </h5>
                            </div>
                            <div class="col-md-5 d-flex justify-content-end">
                                <div class="icon-input">
                                    <input class="form-control float-right" style="width: 250px" type="text"
                                        v-model="searchValue" placeholder="Search..." />
                                    <i class="fa fa-search"></i>
                                </div>
                                <div>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="col-12 h-min-400">
                            <div class="modal-content-result" id="content-result-common">
                                <div v-if="itemLoading" class="animationLoading">
                                    <div id="container-loader">
                                        <div id="one"></div>
                                        <div id="two"></div>
                                        <div id="three"></div>
                                    </div>
                                    <div id="four"></div>
                                    <div id="five"></div>
                                    <div id="six"></div>
                                </div>
                                <div v-else class="item_section">
                                    <div class="panel">
                                        <div class="panel-body">
                                            <table class="table table-bordered table-fixed table-head table-quick"
                                                id="itemList">
                                                <thead>
                                                    <tr class="text-center active">
                                                        <th style="width: 50px;">
                                                            <div v-if="
                                                                Object.keys(
                                                                    chooseItem
                                                                ).length > 0 && Object.values(orderList).length > 0
                                                            "
                                                                class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                                <input type="checkbox"
                                                                    class="custom-control-input other-input-checkbox"
                                                                    id="item-check-all" :value="false"
                                                                    v-model="check_all_order_tracking_data" @change="
                                                                        check_all_tracking_data()
                                                                    ">
                                                                <label class="custom-control-label"
                                                                    for="item-check-all"></label>
                                                            </div>
                                                        </th>
                                                        <th class="vertical-align">
                                                            <input type="text" name="filter" v-model="
                                                                filter_order_no
                                                            " id="filter_order_no" class="form-control"
                                                                autocomplete="off" placeholder="Order No"
                                                                style="background: aliceblue;" :readonly="
                                                                    Object.keys(
                                                                        chooseItem
                                                                    ).length == 0
                                                                " />
                                                        </th>
                                                        <th class="vertical-align">
                                                            <input type="text" name="filter" v-model="
                                                                filter_order_delivery
                                                            " id="filter_order_delivery" class="form-control"
                                                                autocomplete="off" placeholder="Order Delivery"
                                                                style="background: aliceblue;" :readonly="
                                                                    Object.keys(
                                                                        chooseItem
                                                                    ).length == 0
                                                                " />
                                                        </th>
                                                        <th class="vertical-align">
                                                            <input type="text" name="filter" v-model="
                                                                filter_style
                                                            " id="filter_style" class="form-control" autocomplete="off"
                                                                placeholder="Style" style="background: aliceblue;"
                                                                :readonly="
                                                                    Object.keys(
                                                                        chooseItem
                                                                    ).length == 0
                                                                " />
                                                        </th>
                                                        <th class="vertical-align">
                                                            <input type="text" name="filter" v-model="
                                                                filter_season
                                                            " id="filter_season" class="form-control"
                                                                autocomplete="off" placeholder="Season"
                                                                style="background: aliceblue;" :readonly="
                                                                    Object.keys(
                                                                        chooseItem
                                                                    ).length == 0
                                                                " />
                                                        </th>
                                                        <th class="vertical-align">
                                                            <input type="text" name="filter" v-model="
                                                                filter_item
                                                            " id="filter_item" class="form-control" autocomplete="off"
                                                                placeholder="Item" style="background: aliceblue;" :readonly="
                                                                    Object.keys(
                                                                        chooseItem
                                                                    ).length == 0
                                                                " />
                                                        </th>
                                                        <th class="vertical-align">
                                                            <input type="text" name="filter" v-model="
                                                                filter_item_description
                                                            " id="filter_item_description" class="form-control"
                                                                autocomplete="off" placeholder="Item Description"
                                                                style="background: aliceblue;" :readonly="
                                                                    Object.keys(
                                                                        chooseItem
                                                                    ).length == 0
                                                                " />
                                                        </th>
                                                        <th class="vertical-align">
                                                            <input type="text" name="filter" v-model="
                                                                filter_supplier
                                                            " id="filter_supplier" class="form-control"
                                                                autocomplete="off" placeholder="Supplier"
                                                                style="background: aliceblue;" :readonly="
                                                                    Object.keys(
                                                                        chooseItem
                                                                    ).length == 0
                                                                " />
                                                        </th>
                                                        <th class="vertical-align">
                                                            <input type="text" name="filter" v-model="
                                                                filter_article
                                                            " id="filter_article" class="form-control"
                                                                autocomplete="off" placeholder="Article"
                                                                style="background: aliceblue;" :readonly="
                                                                    Object.keys(
                                                                        chooseItem
                                                                    ).length == 0
                                                                " />
                                                        </th>
                                                        <!-- <th class="vertical-align">Color</th> -->
                                                        <th class="vertical-align">
                                                            <input type="text" name="filter" v-model="
                                                                filter_depends_on
                                                            " id="filter_depends_on" class="form-control"
                                                                autocomplete="off" placeholder="Depends On"
                                                                style="background: aliceblue;" :readonly="
                                                                    Object.keys(
                                                                        chooseItem
                                                                    ).length == 0
                                                                " />
                                                        </th>
                                                        <th class="vertical-align">
                                                            <input type="text" name="filter" v-model="
                                                                filter_garment_qty
                                                            " id="filter_garment_qty" class="form-control"
                                                                autocomplete="off" placeholder="Garment Qty"
                                                                style="background: aliceblue;" :readonly="
                                                                    Object.keys(
                                                                        chooseItem
                                                                    ).length == 0
                                                                " />
                                                        </th>
                                                        <th class="vertical-align">
                                                            <input type="text" name="filter" v-model="
                                                                filter_unit_consumption
                                                            " id="filter_unit_consumption" class="form-control"
                                                                autocomplete="off" placeholder="Unit Consumption"
                                                                style="background: aliceblue;" :readonly="
                                                                    Object.keys(
                                                                        chooseItem
                                                                    ).length == 0
                                                                " />
                                                        </th>
                                                        <th class="vertical-align">
                                                            <input type="text" name="filter" v-model="
                                                                filter_uom
                                                            " id="filter_uom" class="form-control" autocomplete="off"
                                                                placeholder="UOM" style="background: aliceblue;" :readonly="
                                                                    Object.keys(
                                                                        chooseItem
                                                                    ).length == 0
                                                                " />
                                                        </th>

                                                        <!-- <th class="vertical-align">Currency</th> -->
                                                        <th class="vertical-align">
                                                            <input type="text" name="filter" v-model="
                                                                filter_unit_price
                                                            " id="filter_unit_price" class="form-control"
                                                                autocomplete="off" placeholder="Unit Price"
                                                                style="background: aliceblue;" :readonly="
                                                                    Object.keys(
                                                                        chooseItem
                                                                    ).length == 0
                                                                " />

                                                        </th>
                                                        <th class="vertical-align">
                                                            <input type="text" name="filter" v-model="
                                                                filter_required_qty
                                                            " id="filter_required_qty" class="form-control"
                                                                autocomplete="off" placeholder="Required Qty"
                                                                style="background: aliceblue;" :readonly="
                                                                    Object.keys(
                                                                        chooseItem
                                                                    ).length == 0
                                                                " />


                                                        </th>
                                                    </tr>
                                                </thead>

                                                <tbody class="xyz-body">
                                                    <tr v-for="(item, f) in orderList" :key="f" class="">
                                                        <td class="text-center">
                                                            <template
                                                                v-if="item.item_name === 'Thread' || item.item_name === 'Zipper' || item.item_name === 'Hidden Zipper'">
                                                                <div v-if="item.item_name === 'Thread'"
                                                                    class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                                    <input :disabled="parseInt(item.depends_on) === 0"
                                                                        @change="calculate_total_garments" type="checkbox"
                                                                        class="custom-control-input" :id="'item-' + item.id"
                                                                        v-model="selectedItems" :value="item">
                                                                    <label class="custom-control-label"
                                                                        :class="parseInt(item.depends_on) === 0 ? 'disable-color' : ''"
                                                                        :for="'item-' + item.id"></label>
                                                                </div>
                                                                <div v-if="item.item_name === 'Zipper' || item.item_name === 'Hidden Zipper'"
                                                                    class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                                    <input :disabled="parseInt(item.depends_on) !== 3"
                                                                        @change="calculate_total_garments" type="checkbox"
                                                                        class="custom-control-input" :id="'item-' + item.id"
                                                                        v-model="selectedItems" :value="item">
                                                                    <label class="custom-control-label"
                                                                        :class="parseInt(item.depends_on) === 0 ? 'disable-color' : ''"
                                                                        :for="'item-' + item.id"></label>
                                                                </div>
                                                            </template>
                                                            <template v-else>
                                                                <div
                                                                    class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                                    <input type="checkbox"
                                                                        @change="calculate_total_garments"
                                                                        class="custom-control-input other-input-checkbox"
                                                                        :id="'item-' + item.id" v-model="selectedItems"
                                                                        :value="item">
                                                                    <label class="custom-control-label"
                                                                        :for="'item-' + item.id"></label>
                                                                </div>
                                                            </template>
                                                        </td>
                                                        <td> {{ item.order_code }} </td>
                                                        <td> {{ item.order_delivery_date }} </td>
                                                        <td> {{ item.stl_no }} </td>
                                                        <td> {{ item.season_name }} </td>
                                                        <td> {{ item.item_name }}</td>
                                                        <td>
                                                            {{ item.item_description }}
                                                            <br>
                                                            {{ item.composition }}, {{ item.construction }}
                                                        </td>
                                                        <td> {{ item.supplier_name }} </td>
                                                        <td> {{ item.article_name }}</td>
                                                        <td class="text-center">
                                                            <span v-if="parseInt(item.depends_on) === 0">None</span>
                                                            <span v-if="parseInt(item.depends_on) === 1">Color</span>
                                                            <span v-if="parseInt(item.depends_on) === 2">Size</span>
                                                            <span v-if="parseInt(item.depends_on) === 3">Color &
                                                                Size</span>
                                                            <span v-if="parseInt(item.depends_on) === 4">Country</span>
                                                        </td>
                                                        <!-- <td> {{ item.color_name }}</td> -->
                                                        <td> {{ item.garments_qty }} </td>
                                                        <td> {{ item.unit_consumption }}</td>
                                                        <td> {{ item.uom }}</td>
                                                        <!-- <td>
                                                            {{ item.tex_count }} - <br>
                                                            {{ item.size }}
                                                        </td> -->
                                                        <!-- <td> {{ item.currency }}</td> -->
                                                        <td> {{ item.precost_unit_price }}</td>
                                                        <td> {{ item.precost_req_qty }}</td>
                                                    </tr>
                                                    <tr v-if="orderList.length === 0">
                                                        <td colspan="14">
                                                            <h4 class="text-center"> No item found! </h4>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div style="display: flex; justify-content: center;">
                            <div class="form-group has-float-label">
                                <input type="text" v-model="total_gmt_qty" class="form-control" id="total_garments_qty"
                                    placeholder="Total Garments Qty" readonly />
                                <label for="total_garments_qty">Total Garments Qty :</label>
                            </div>
                        </div>
                        <div class="inner_buttons">
                            <button class=" btn btn-sm btn-outline-success confirm-disbursed" id="modal_data" type="submit"
                                tabindex="0" @click="selectedOk">
                                <i class="las la-check"></i> Done
                            </button>
                            <a class=" prev_btn btn btn-outline-danger btn-sm" data-toggle="tooltip" data-dismiss="modal"><i
                                    class="las la-times"></i> Cancel </a>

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
                    <div v-if="singleBom.item_name === 'Thread'">
                        <div class="panel panel-info border-panel">
                            <div class="panel-heading">Order Tracking For</div>
                            <div class="panel-body">
                                <ThreadComponent :singleBom="singleBom" :shades="shades" :thread_brands="thread_brands"
                                    :fields="fields" @submitForm="submitFormData" />
                            </div>
                        </div>
                    </div>
                    <div v-else-if="singleBom.item_name === 'Zipper' || singleBom.item_name === 'Hidden Zipper'">
                        <div class="panel panel-info border-panel">
                            <div class="panel-heading">Order Tracking For</div>
                            <div class="panel-body">
                                <ZipperComponent :singleBom="singleBom" :tapes="tapes" :fields="fields"
                                    :uom="attributes.uom" :article_measurements="article_measurements"
                                    @submitForm="submitFormData" />
                            </div>
                        </div>
                    </div>
                    <div v-else>
                        <bookingDetails v-if="dataLoading" :getdata="getdata" :summary="summary" :fields="fields"
                            :suppliers="attributes.supplier" @modalTracking="nextStepTracking"></bookingDetails>
                    </div>
                    <!-- <div v-else>
                        <div class="panel panel-info border-panel">
                            <div class="panel-heading">Booking Details</div>
                            <div class="panel-body">
                                <div class="item_section fixed_making border-1">
                                    <table class="table table-bordered table-hover table-fixed table-head table-quick" id="itemList">
                                        <thead>
                                            <tr class="text-center active">

                                                <th class="vertical-align">Item </th>
                                                <th class="vertical-align">Item Description </th>
                                                <th class="vertical-align">Supplier</th>
                                                <th class="vertical-align">Article</th>
                                                <th class="vertical-align">Unit Consumption</th>
                                                <th class="vertical-align">UOM</th>
                                                <th class="vertical-align">Unit Price</th>
                                                <th class="vertical-align">Garments Qty</th>
                                                <th class="vertical-align">Required Qty</th>
                                                <th class="vertical-align" width="120">Booking Qty</th>
                                                <th class="vertical-align">Total Value</th>
                                            </tr>
                                        </thead>
                                        <tbody v-if="dataLoading">
                                            <tr>
                                                <td colspan="11"><h4 class="text-center">Loading...</h4></td>
                                            </tr>
                                        </tbody>
                                        <tbody v-else class="xyz-body">
                                            <tr v-for="(item, f) in getdata" :key="f" class="">

                                                <td> {{ item.item_name }}</td>
                                                <td>
                                                    {{ item .item_description }}
                                                    <br>
                                                    {{ item.composition }}, {{ item.construction }}
                                                </td>
                                                <td> {{ item.supplier_name }} </td>
                                                <td> {{ item.article_name }}</td>
                                                <td> {{ item.unit_consumption }}</td>
                                                <td> {{ item.uom }}</td>
                                                <td> {{ item.precost_unit_price }}</td>
                                                <td> {{ item.garments_qty }}</td>
                                                <td> {{ item.precost_req_qty }}</td>
                                                <td>
                                                    <input type="number" step="any" :value="item.booking_qty" class="form-control cursor-pointer" @click="selectedBom(item,f)" readonly>
                                                </td>
                                                <td> {{ item.total_value }}</td>

                                            </tr>
                                            <tr v-if="getdata.length === 0" >
                                                <td colspan="13"> <h4 class="text-center"> No item found! </h4></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="panel panel-info border-panel">
                                    <div class="panel-body">
                                        <div class='row'>
                                            <div class='col-xs-12 col-sm-8 pr0'>
                                                <div class="form-group has-float-label mb-0">
                                                    <textarea v-model="fields.remarks" id="remarks" class="form-control" rows="2"></textarea>
                                                    <label for="remarks">Remarks</label>
                                                </div>
                                            </div>
                                            <div class='col-xs-12 col-sm-2'>
                                                <div class="form-group has-float-label has-required mb-0">
                                                    <input type="date" class="form-control" id="piDate" placeholder=" Shipment Date" v-model="fields.shipment_date" required>
                                                    <label for="piDate"> Shipment Date</label>
                                                </div>
                                            </div>
                                            <div class='col-xs-12 col-sm-2 pr0'>

                                                <div class="submit-invoice invoice-save-btn pull-right">
                                                    <button type="button" class="btn btn-outline-success" @click="formSubmit()"> <i class="fa fa-save"></i> Save</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->

                </div>
            </div>
        </div>
        <!-- breakdown modal -->
        <div class="modal fade apps-modal" id="bomModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel"
            aria-hidden="true" data-backdrop="false">
            <div class="modal-dialog modal-dialog-centered" role="document"
                style="max-width: 95%;width: 100%;left: 180px;top: 10px;border-radius: 15px;">
                <div class="modal-content"
                    style="height:auto;width: 75%;left: 12%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 400px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i
                            class="fa fa-times"></i></button>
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
                                            <th class="vertical-align" width="5%">Difference</th>
                                            <!-- Unit Price - Booking Price -->
                                            <th class="vertical-align" width="5%">UOM</th>
                                            <th class="vertical-align" width="10%">Cone Qty</th>
                                            <th width="10%" class="vertical-align">Booking Qty</th>
                                            <th width="10%" class="vertical-align">Total Value</th>
                                            <!-- Booking Price * Booking Qty -->
                                        </tr>

                                    </thead>
                                    <tbody class="xyz-body" v-for="(orderDeta, k) in singleBom.orderDetails">
                                        <tr class="sticky-heading">
                                            <td colspan="6"><b>{{ orderDeta.orderBom.order_code }}</b></td>
                                            <td colspan="6" class="text-right">
                                                <b style="float:left;">Total Order Price: {{
                                                    parseFloat(orderDeta.orderBom.total_price).toFixed(4)
                                                }}</b>
                                                <b style="float:right;">Total Booking Price: {{
                                                    parseFloat(orderDeta.orderBom.total_booking_price).toFixed(4)
                                                }}</b>
                                            </td>
                                        </tr>
                                        <template v-for="(d, ck) in orderDeta.orderPo">
                                            <tr class="active">
                                                <td colspan="2">{{ d.color_name }}</td>
                                                <td colspan="2">
                                                    <v-select v-model="d.shade_id" :options="shades" label="shade_name"
                                                        :reduce="shade => shade.id" placeholder="Choose Shade..."
                                                        :id="`item-thread-shade-${k}`">

                                                    </v-select>
                                                </td>
                                                <td colspan="3">
                                                    <v-select v-model="d.brand" :options="getThreadBrand"
                                                        placeholder="Choose..." id="item-thread-brand">
                                                    </v-select>
                                                </td>
                                                <td colspan="4"></td>
                                            </tr>
                                            <template v-for="(tex, k) in d.texCount">
                                                <!-- <threadTex :color="d" :texd="tex" :uom="singleBom.uom"></threadTex> -->
                                                <tr>
                                                    <td> {{ tex.tex_name }} </td>
                                                    <td class="text-center"> {{ tex.length }} </td>

                                                    <td class="text-right">{{ parseFloat(singleBom.consumption) +
                                                        parseFloat(singleBom.extra_qty)
                                                    }}</td>
                                                    <td>
                                                        <input type="text" step="any"
                                                            class="form-control cursor-pointer text-right"
                                                            v-model="tex.unit_consumption"
                                                            @input="threadUnitConsumption(tex, d.qty, orderDeta, singleBom)">
                                                    </td>
                                                    <td class="text-right">{{ singleBom.precost_unit_price }}</td>
                                                    <td>
                                                        <input type="text" step="any"
                                                            class="form-control cursor-pointer text-right"
                                                            v-model="tex.booking_price"
                                                            @input="threadPriceDifference(tex, singleBom.precost_unit_price, orderDeta, singleBom)">
                                                    </td>
                                                    <td class="text-right">{{ tex.price_difference }}</td>
                                                    <td class="text-center">{{ singleBom.uom }}</td>

                                                    <td class="text-center"> {{ tex.req_qty }} </td>
                                                    <td>
                                                        <input type="text" step="any"
                                                            class="form-control cursor-pointer text-center"
                                                            v-model="tex.booking_qty"
                                                            @input="threadTotalValue(tex, orderDeta, singleBom)">
                                                    </td>
                                                    <td class="text-right">{{ tex.total_value }}</td>
                                                </tr>
                                            </template>

                                        </template>
                                        <tr>
                                            <td colspan="9" class="text-right"><b>Total</b></td>
                                            <td class="text-center"><b>{{
                                                parseFloat(orderDeta.orderBom.total_booking_qty).toFixed(4)
                                            }}</b>
                                            </td>
                                            <td class="text-right"><b>{{
                                                parseFloat(orderDeta.orderBom.total_booking_value).toFixed(4)
                                            }}</b>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div v-else>
                                <div
                                    v-if="singleBom.depends_on === '1' || singleBom.depends_on === '2' || singleBom.depends_on === '0' || singleBom.depends_on === ''">
                                    <table class="table table-bordered table-hover table-fixed table-head table-quick"
                                        id="itemList">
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
                                                <th class="vertical-align"
                                                    v-if="singleBom.item_name === 'Zipper' || singleBom.item_name === 'Hidden Zipper'"
                                                    width="80">Measurements</th>
                                            </tr>

                                        </thead>

                                        <tbody class="xyz-body" v-for="(orderDeta, k) in singleBom.orderDetails">
                                            <tr>
                                                <td colspan="10">{{ orderDeta.orderBom.order_code }}</td>
                                            </tr>
                                            <template
                                                v-if="orderDeta.orderBom.depends_on === '0' || orderDeta.orderBom.depends_on === ''">

                                                <tr>
                                                    <td>{{ k + 1 }}</td>

                                                    <td>
                                                        {{ orderDeta.orderBom.item_description }}
                                                        <br>
                                                        {{ orderDeta.orderBom.composition }}, {{
                                                            orderDeta.orderBom.construction
                                                        }}
                                                    </td>
                                                    <td> {{ orderDeta.orderBom.unit_consumption }}</td>
                                                    <td>{{ orderDeta.orderBom.uom }}</td>

                                                    <td> - </td>
                                                    <td> - </td>
                                                    <td> {{ orderDeta.orderBom.garments_qty }} </td>
                                                    <td> {{ orderDeta.orderBom.precost_req_qty }} </td>
                                                    <td>
                                                        <input type="number" step="any" class="form-control cursor-pointer"
                                                            v-model="orderDeta.orderBom.booking_qty">
                                                    </td>
                                                    <td
                                                        v-if="singleBom.item_name === 'Zipper' || singleBom.item_name === 'Hidden Zipper'">
                                                        <input type="text" step="any" class="form-control cursor-pointer"
                                                            @input="singleDetailChange()">
                                                    </td>
                                                </tr>
                                            </template>

                                            <template v-if="orderDeta.orderBom.depends_on === '1'"
                                                v-for="(data, k) in orderDeta.orderPo">

                                                <tr>
                                                    <td>{{ k + 1 }}</td>

                                                    <td>
                                                        {{ orderDeta.orderBom.item_description }}
                                                        <br>
                                                        {{ orderDeta.orderBom.composition }}, {{
                                                            orderDeta.orderBom.construction
                                                        }}
                                                    </td>
                                                    <td> {{ orderDeta.orderBom.unit_consumption }}</td>
                                                    <td>{{ orderDeta.orderBom.uom }}</td>

                                                    <td> {{ data.color_name }} </td>
                                                    <td> - </td>
                                                    <td> {{ data.qty }} </td>
                                                    <td> {{ data.req_qty }} </td>
                                                    <td>
                                                        <input type="number" step="any" class="form-control cursor-pointer"
                                                            v-model="data.booking_qty">
                                                    </td>
                                                    <td
                                                        v-if="singleBom.item_name === 'Zipper' || singleBom.item_name === 'Hidden Zipper'">
                                                        <input type="text" step="any" class="form-control cursor-pointer"
                                                            @input="singleDetailChange()">
                                                    </td>
                                                </tr>
                                            </template>
                                            <template v-if="orderDeta.orderBom.depends_on === '2'"
                                                v-for="(data, k) in orderDeta.poSize">
                                                <tr>
                                                    <td>{{ k + 1 }}</td>

                                                    <td>
                                                        {{ orderDeta.orderBom.item_description }}
                                                        <br>
                                                        {{ orderDeta.orderBom.composition }}, {{
                                                            orderDeta.orderBom.construction
                                                        }}
                                                    </td>
                                                    <td> {{ orderDeta.orderBom.unit_consumption }}</td>
                                                    <td>{{ orderDeta.orderBom.uom }}</td>

                                                    <td> - </td>
                                                    <td> {{ data.size_name }} </td>
                                                    <td> {{ data.qty }} </td>
                                                    <td> {{ data.req_qty }} </td>
                                                    <td>
                                                        <input type="number" step="any" class="form-control cursor-pointer"
                                                            v-model="data.booking_qty">
                                                    </td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                                <div v-if="singleBom.depends_on === '3'">
                                    <table class="table table-bordered table-hover table-fixed table-head table-quick"
                                        id="itemList">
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
                                                <th class="vertical-align"
                                                    v-if="singleBom.item_name === 'Zipper' || singleBom.item_name === 'Hidden Zipper'"
                                                    width="80">Measurements</th>
                                                <th class="vertical-align">Total Value</th>
                                            </tr>

                                        </thead>

                                        <tbody class="xyz-body" v-for="(orderDeta, k) in singleBom.orderDetails">
                                            <tr class="sticky-heading">
                                                <td colspan="8"><b>{{ orderDeta.orderBom.order_code }}</b></td>
                                                <td colspan="6" class="text-right">
                                                    <b style="float:left;">Total Order Price: {{
                                                        parseFloat(orderDeta.orderBom.total_price).toFixed(4)
                                                    }}</b>
                                                    <b style="float:right;">Total Booking Price: {{
                                                        parseFloat(orderDeta.orderBom.total_booking_price).toFixed(4)
                                                    }}</b>
                                                </td>
                                            </tr>

                                            <template v-for="(d, ck) in orderDeta.orderPo">
                                                <template v-for="(data, k) in orderDeta.poSize">
                                                    <tr>
                                                        <td>{{ k + 1 }}</td>

                                                        <td>
                                                            {{ orderDeta.orderBom.item_description }}
                                                            <br>
                                                            {{ orderDeta.orderBom.composition }}, {{
                                                                orderDeta.orderBom.construction
                                                            }}
                                                        </td>
                                                        <td class="text-right">{{ parseFloat(singleBom.consumption) +
                                                            parseFloat(singleBom.extra_qty)
                                                        }}</td>
                                                        <td>
                                                            <input type="text" step="any"
                                                                class="form-control cursor-pointer text-right"
                                                                v-model="data.unit_consumption"
                                                                @input="zipperUnitConsumption(data, data.qty, orderDeta, singleBom)">
                                                        </td>
                                                        <td class="text-right">{{ singleBom.precost_unit_price }}</td>
                                                        <td>
                                                            <input type="text" step="any"
                                                                class="form-control cursor-pointer text-right"
                                                                v-model="data.booking_price"
                                                                @input="zipperPriceOverflowCheck(data, orderDeta, singleBom)">
                                                        </td>
                                                        <td>{{ orderDeta.orderBom.uom }}</td>

                                                        <td> {{ d.color_name }} </td>
                                                        <td> {{ data.size_name }} </td>

                                                        <td> {{ data.qty }} </td>

                                                        <td> {{ data.req_qty }} </td>
                                                        <td>
                                                            <input type="number" step="any"
                                                                class="form-control cursor-pointer"
                                                                v-model="data.booking_qty"
                                                                @input="zipperTotalValue(data, orderDeta, singleBom, 2)">

                                                        </td>
                                                        <td
                                                            v-if="singleBom.item_name === 'Zipper' || singleBom.item_name === 'Hidden Zipper'">
                                                            <input type="text" step="any"
                                                                class="form-control cursor-pointer"
                                                                v-model="data.size_length">
                                                        </td>
                                                        <td class="text-right">{{ data.total_value }}</td>
                                                    </tr>
                                                </template>
                                            </template>
                                            <tr>
                                                <td colspan="11" class="text-right"><b>Total</b></td>
                                                <td class="text-center"><b>{{
                                                    parseFloat(orderDeta.orderBom.total_booking_qty).toFixed(4)
                                                }}</b></td>
                                                <td></td>
                                                <td class="text-right"><b>{{
                                                    parseFloat(orderDeta.orderBom.total_booking_value).toFixed(4)
                                                }}</b></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group has-float-label">
                                    <textarea v-model="singleBom.item_description" id="item_description"
                                        class="form-control" cols="30" rows="3"></textarea>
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
                                        <a data-toggle="tooltip" data-placement="top" title=""
                                            data-original-title="Total Booking Quantity" class="number">
                                            {{ singleBom.booking_qty }}
                                        </a>
                                    </div>
                                    <div class="info-box1" v-if="singleBom.item_name !== 'Thread'">
                                        <!-- <p>Total Price</p>  -->
                                        <a data-toggle="tooltip" data-placement="top" title=""
                                            data-original-title="Total Booking Value" class="number">
                                            {{ singleBom.total_value }}
                                        </a>
                                    </div>
                                    <div class="info-box1" v-if="singleBom.item_name === 'Thread'">
                                        <!-- <p>Total Price</p>  -->
                                        <a data-toggle="tooltip" data-placement="top" title=""
                                            data-original-title="Total Booking Quantity" class="number">
                                            {{ singleBom.total_booking_qty }}
                                        </a>
                                    </div>
                                    <div class="info-box1" v-if="singleBom.item_name === 'Thread'">
                                        <!-- <p>Total Price</p>  -->
                                        <a data-toggle="tooltip" data-placement="top" title=""
                                            data-original-title="Total Booking Value" class="number">
                                            {{ singleBom.total_booking_value }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="submit-invoice invoice-save-btn pull-right">
                                    <button type="button" class="btn btn-outline-success" @click="seletedDetailsOk"> <i
                                            class="fa fa-check"></i> OK &nbsp; </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- send commercial modal -->
        <div class="modal fade apps-modal apps-data-modal" id="addNewItemModal" tabindex="-1" role="dialog"
            aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content"
                    style="height:auto;width: 50%; border-radius: 10px;min-height: 150px;border:1px solid #ccc; box-shadow: 1px 1px 0px 0px #ccc;">
                    <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button> -->
                    <div class="content-area p-4">
                        <h4 class="font-weight-bold text-center"> Tracking Crated successfully done! </h4>
                        <hr>
                        <div class="item_section">
                            <h4>Your Tracking ID #: {{ tracking_no }}</h4>
                            <br>
                            <div class="row">
                                <div class="col">
                                    <a class="prev_btn btn btn-outline-danger"
                                        :href="url + '/merch/order_sample_tracking'"><i class="las la-times"></i> Cancel
                                    </a>
                                </div>
                                <div class="col">
                                    <a class="btn btn-sm btn-outline-success pull-right" @click="sentCommercial()"><i
                                            class="las la-mail-bulk"></i> Send To Commercial</a>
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
import bookingGreige from './BookingGreige.vue';
import ThreadComponent from './ThreadComponent.vue';
import bookingDetails from './BookingDetails.vue';
import ZipperComponent from './ZipperComponent.vue';

export default {
    name: "Booking-Create",
    components: {
        bookingGreige, ThreadComponent, bookingDetails, ZipperComponent
    },
    props: ['attributes'],
    data() {
        return {
            total_gmt_qty: null,
            filter_order_no: "",
            filter_order_delivery: "",
            filter_style: "",
            filter_season: "",
            filter_item: "",
            filter_item_description: "",
            filter_supplier: "",
            filter_article: "",
            filter_depends_on: "",
            filter_unit_consumption: "",
            filter_uom: "",
            filter_unit_price: "",
            filter_required_qty: "",
            filter_garment_qty: "",
            check_all_order_tracking_data: false,
            url: window.location.origin,
            dataLoading: false,
            itemLoading: false,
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
                zipper_uom: ''
            },
            inputs: {
                total_booking_qty: 0,
                total_booking_value: 0,
            },
            getdata: [],
            getThreadBrand: ['Astra', 'Dual Duty', 'Epic', 'PPC'],
            getBookingCategory: ['Greige', 'Assort'],
            getBookingPo: ['yes', 'no'],
            singleBom: {},
            summary: {},
            chooseItem: {},
            searchValue: "",
            selectedItems: [],
            errors: {},
            shades: [],
            thread_brands: [],
            tapes: [],
            editIndex: '',
            tracking_no: '',
            bookingGreigeFlag: false,
            bookingPoFlag: true,
            bookingCatFlag: false,
            article_measurements: [],

        }
    },

    computed: {
        orderList() {
            // let resultArray = this.chooseItem;
            let resultArray = $.map(
                this.chooseItem,
                function (value, index) {
                    return [value];
                }
            );
            if (this.searchValue != "" && this.searchValue) {
                resultArray = resultArray.filter((item) => {
                    let filter_dep_on = null;
                    if (item.depends_on == 0) {
                        filter_dep_on = 'none';
                    }
                    if (item.depends_on == 1) {
                        filter_dep_on = 'color';
                    }
                    if (item.depends_on == 2) {
                        filter_dep_on = 'size';
                    }
                    if (item.depends_on == 3) {
                        filter_dep_on = 'color & size';
                    }
                    if (item.depends_on == 4) {
                        filter_dep_on = 'country';
                    }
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
                        item.order_delivery_date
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
                        (item.item_description + item.composition + ', ' + item.construction)
                            ?.toLowerCase()
                            .includes(
                                this.searchValue.toLowerCase().trim()
                            ) ||
                        item.supplier_name
                            ?.toLowerCase()
                            .includes(
                                this.searchValue.toLowerCase().trim()
                            ) ||
                        filter_dep_on
                            ?.toLowerCase()
                            .includes(
                                this.searchValue.toLowerCase().trim()
                            ) ||
                        item.unit_consumption
                            ?.toLowerCase()
                            .includes(
                                this.searchValue.toLowerCase().trim()
                            ) ||
                        item.uom
                            ?.toLowerCase()
                            .includes(
                                this.searchValue.toLowerCase().trim()
                            ) ||
                        item.precost_unit_price
                            ?.toLowerCase()
                            .includes(
                                this.searchValue.toLowerCase().trim()
                            ) ||
                        item.precost_req_qty
                            ?.toLowerCase()
                            .includes(
                                this.searchValue.toLowerCase().trim()
                            ) ||
                        item.garments_qty
                            ?.toLowerCase()
                            .includes(
                                this.searchValue.toLowerCase().trim()
                            )
                    );
                });
            }
            if (this.filter_order_no && this.filter_order_no.trim().lenght != 0) {
                resultArray = resultArray.filter((value) => {
                    return value.order_code
                        ?.toLowerCase()
                        .includes(
                            this.filter_order_no.trim().toLowerCase().trim()
                        );
                });
            }
            if (this.filter_order_delivery && this.filter_order_delivery.trim().lenght != 0) {
                resultArray = resultArray.filter((value) => {
                    return value.order_delivery_date
                        ?.toLowerCase()
                        .includes(
                            this.filter_order_delivery.trim().toLowerCase().trim()
                        );
                });
            }
            if (this.filter_style && this.filter_style.trim().lenght != 0) {
                resultArray = resultArray.filter((value) => {
                    return value.stl_no
                        ?.toLowerCase()
                        .includes(
                            this.filter_style.trim().toLowerCase().trim()
                        );
                });
            }
            if (this.filter_season && this.filter_season.trim().lenght != 0) {
                resultArray = resultArray.filter((value) => {
                    return value.season_name
                        ?.toLowerCase()
                        .includes(
                            this.filter_season.trim().toLowerCase().trim()
                        );
                });
            }
            if (this.filter_item && this.filter_item.trim().lenght != 0) {
                resultArray = resultArray.filter((value) => {
                    return value.item_name
                        ?.toLowerCase()
                        .includes(
                            this.filter_item.trim().toLowerCase().trim()
                        );
                });
            }
            if (this.filter_item_description && this.filter_item_description.trim().lenght != 0) {
                resultArray = resultArray.filter((value) => {
                    return (value.item_description + value.composition + ', ' + value.construction)
                        ?.toLowerCase()
                        .includes(
                            this.filter_item_description.trim().toLowerCase().trim()
                        );
                });
            }
            if (this.filter_supplier && this.filter_supplier.trim().lenght != 0) {
                resultArray = resultArray.filter((value) => {
                    return value.supplier_name
                        ?.toLowerCase()
                        .includes(
                            this.filter_supplier.trim().toLowerCase().trim()
                        );
                });
            }
            if (this.filter_article && this.filter_article.trim().lenght != 0) {
                resultArray = resultArray.filter((value) => {
                    return value.article_name
                        ?.toLowerCase()
                        .includes(
                            this.filter_article.trim().toLowerCase().trim()
                        );
                });
            }
            if (this.filter_depends_on && this.filter_depends_on.trim().lenght != 0) {

                resultArray = resultArray.filter((value) => {
                    let f_dep_on = null;
                    if (value.depends_on == 0) {
                        f_dep_on = 'none';
                    }
                    if (value.depends_on == 1) {
                        f_dep_on = 'color';
                    }
                    if (value.depends_on == 2) {
                        f_dep_on = 'size';
                    }
                    if (value.depends_on == 3) {
                        f_dep_on = 'color & size';
                    }
                    if (value.depends_on == 4) {
                        f_dep_on = 'country';
                    }

                    return f_dep_on
                        ?.toLowerCase()
                        .includes(
                            this.filter_depends_on.trim().toLowerCase()
                        );
                });
            }
            if (this.filter_unit_consumption && this.filter_unit_consumption.trim().lenght != 0) {
                resultArray = resultArray.filter((value) => {
                    return value.unit_consumption
                        ?.toLowerCase()
                        .includes(
                            this.filter_unit_consumption.trim().toLowerCase().trim()
                        );
                });
            }
            if (this.filter_uom && this.filter_uom.trim().lenght != 0) {
                resultArray = resultArray.filter((value) => {
                    return value.uom
                        ?.toLowerCase()
                        .includes(
                            this.filter_uom.trim().toLowerCase().trim()
                        );
                });
            }
            if (this.filter_unit_price && this.filter_unit_price.trim().lenght != 0) {
                resultArray = resultArray.filter((value) => {
                    return value.precost_unit_price
                        ?.toLowerCase()
                        .includes(
                            this.filter_unit_price.trim().toLowerCase().trim()
                        );
                });
            }
            if (this.filter_required_qty && this.filter_required_qty.trim().lenght != 0) {
                resultArray = resultArray.filter((value) => {
                    return value.precost_req_qty
                        ?.toLowerCase()
                        .includes(
                            this.filter_required_qty.trim().toLowerCase().trim()
                        );
                });
            }
            if (this.filter_garment_qty && this.filter_garment_qty.trim().lenght != 0) {
                resultArray = resultArray.filter((value) => {
                    return value.garments_qty
                        ?.toLowerCase()
                        .includes(
                            this.filter_garment_qty.trim().toLowerCase().trim()
                        );
                });
            }

            this.check_all_order_tracking_data = false;
            if (Object.values(resultArray).length > 0 && Object.values(this.selectedItems).length > 0) {
                let all_enable_id = [];
                for (let i = 0; i < Object.values(resultArray).length; i++) {
                    if (resultArray[i].item_name === 'Thread' || resultArray[i].item_name === 'Zipper' || resultArray[i].item_name === 'Hidden Zipper') {
                        if (resultArray[i].item_name === 'Zipper' || resultArray[i].item_name === 'Hidden Zipper') {
                            if (parseInt(resultArray[i].depends_on) === 3) {
                                all_enable_id.push(resultArray[i].id);
                            }
                        }
                        if (resultArray[i].item_name === 'Thread') {
                            if (parseInt(resultArray[i].depends_on) != 0) {
                                all_enable_id.push(resultArray[i].id);
                            }
                        }
                    } else {
                        all_enable_id.push(resultArray[i].id);
                    }
                }
                let unselected_item_found = false;
                for (let m = 0; m < all_enable_id.length; m++) {

                    let found_id = false;
                    for (let k = 0; k < Object.values(this.selectedItems).length; k++) {
                        if (this.selectedItems[k].id == all_enable_id[m]) {
                            found_id = true;
                        }
                    }
                    if (found_id == false) {
                        unselected_item_found = true
                    }
                }

                this.check_all_order_tracking_data = true;
                if (unselected_item_found) {
                    this.check_all_order_tracking_data = false;
                }
            }
            return resultArray;
        },
    },
    created() {
        if (this.attributes.order_info !== '') {
            this.fields.unit_id = parseInt(this.attributes.order_info.unit_id);
            this.fields.buyer_id = (this.attributes.order_info.mr_buyer_b_id);
            this.fields.supplier_id = [this.attributes.order_info.fabric_sup];
            // setTimeout(() => {
            //     this.changeSupplier();
            //     setTimeout(() => this.bookingFilter(), 500);
            // }, 1000);
            this.changeSupplier();
            setTimeout(() => this.bookingFilter(), 200);
        }
    },
    methods: {
        bookingFilter() {
            let flag = 0;
            let message = 'Something wrong, please try again!';
            if (this.fields.unit_id === '') {
                flag = 1;
                message = 'Unit fields is required';
            } else if (this.fields.buyer_id === '') {
                flag = 1;
                message = 'Buyer fields is required';
            } else if (this.fields.supplier_id === '') {
                flag = 1;
                message = 'Supplier fields is required';

            } else if (this.fields.booking_supplier_id === '') {
                flag = 1;
                message = 'Booking Supplier fields is required';
            }
            if (flag === 0) {
                $("#right_modal_common").modal('show');
                this.filterBookSearch();
            } else {
                $.notify(message, 'error');
            }
        },
        filterBookSearch() {
            this.selectedItems = [];
            this.itemLoading = true;
            axios.get(this.url + '/merch/order-tracking-get-item', {
                params: this.fields,
            })
                .then(response => {
                    // console.log(response.data)
                    if (response.data.type === 'success') {
                        if (response.data.getItems === '' || response.data.booking === null) {
                            $.notify('No tracking Item found!', 'error');
                            this.chooseItem = '';
                        } else {
                            this.chooseItem = response.data.getItems;
                            if (this.attributes.order_info !== '') {
                                // setTimeout(() => {
                                //     this.searchValue = this.attributes.order_info.order_code;
                                //     if(this.orderList.length > 0){
                                //         this.selectedItems.push(this.orderList[0]);
                                //         this.selectedOk();
                                //     }
                                // }, 1000); 
                                this.searchValue = this.attributes.order_info.order_code;
                                if (this.orderList.length > 0) {
                                    this.selectedItems.push(this.orderList[0]);
                                    this.selectedOk();
                                }
                            }
                        }
                    } else {
                        $.notify(response.data.message, response.data.type);
                    }

                    setTimeout(() => this.itemLoading = false, 200);

                })
                .catch(error => {
                    console.log(error)
                    this.errors = true;
                })
        },
        selectedOk() {
            if (this.selectedItems.length > 0) {
                $('.app-loader').show();
                let baseUrl = this.url + '/merch/selected-order-item-tracking';
                if (this.fields.booking_category === 'Greige') {
                    baseUrl = this.url + '/merch/selected-order-group-item-tracking';
                }
                axios.post(baseUrl, {
                    booking_supplier_id: this.fields.booking_supplier_id,
                    buyer_id: this.fields.buyer_id,
                    po_status: this.fields.po_status, booking_category: this.fields.booking_category, items: this.selectedItems
                })
                    .then(response => {
                        $('.app-loader').hide();
                        if (this.fields.booking_category == 'Greige') {
                            this.bookingGreigeFlag = true;
                        } else {
                            this.bookingGreigeFlag = false;
                        }

                        // console.log(response.data)
                        if (response.data.type === 'success') {
                            this.dataLoading = false;
                            this.getdata = response.data.value;
                            this.singleBom = {};
                            this.editIndex = '';
                            this.fields.description = '';
                            if (this.fields.booking_category == 'Greige') {
                                this.summary = response.data.summary;
                            } else {
                                this.summary = response.data.summary.item;
                                this.fields.shipment_date = this.attributes.date;
                                if (response.data.summary.item.item_name === 'Thread') {
                                    this.editIndex = response.data.summary.item_key;
                                    this.fields.description = response.data.summary.item_description;
                                    this.shades = response.data.shades;
                                    this.thread_brands = response.data.thread_brands;
                                    this.singleBom = response.data.summary.item;
                                } else if (response.data.summary.item.item_name === 'Zipper' || response.data.summary.item.item_name === 'Hidden Zipper') {
                                    this.editIndex = response.data.summary.item_key;
                                    this.fields.description = response.data.summary.item_description;
                                    this.tapes = response.data.tapes;
                                    this.article_measurements = response.data.article_measurements;
                                    this.singleBom = response.data.summary.item;
                                    this.zipperOnLoadComponentCalcultation();
                                } else {
                                    this.dataLoading = true;
                                }

                            }
                            $('.close').click();
                        } else {
                            $.notify(response.data.message, response.data.type);
                        }
                    })
                    .catch(error => {
                        $('.app-loader').hide();
                        $.notify("Something wrong, please try again!", 'error');
                        console.log(error)
                        console.log('error')
                    })
            } else {
                $.notify('No item choose!', 'error');
            }
        },
        checkAllGroup(val) {
            if ($("#book-" + val).is(':checked')) {
                $('.pay-' + id).each(function () {
                    $(this).prop("checked", true);
                });
            } else {
                console.log('no-checked');
            }

        },
        selectedBom(item, index) {//Arman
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
        changePrice(category, key) {
            let qty = this.getdata.details[category][key].pi_qty ?? 0;
            let price = this.getdata.details[category][key].pi_price ?? 0;
            this.getdata.details[category][key].pi_value = parseFloat(qty * price).toFixed(4);
            this.totoalCalculate()
        },
        totoalCalculate() {
            let totalQty = 0;
            let totalValue = 0;
            $.each(this.getdata.details, function (cat, items) {
                $.each(items, function (index, val) {
                    if (parseFloat(val.pi_price) > 0) {
                        totalQty += parseFloat(val.pi_qty);
                        totalValue += parseFloat(val.pi_value);
                    }
                });
            });
            this.inputs.total_pi_qty = parseFloat(totalQty);
            this.inputs.total_pi_value = parseFloat(totalValue).toFixed(4);
        },
        pivalue: function (qty, price) {
            return parseFloat(qty * price).toFixed(4);
        },
        formSubmit() {
            $('.app-loader').show();
            this.fields.data = this.getdata;
            axios.post(this.url + '/merch/order-tracking', this.fields)
                .then(response => {
                    $('.app-loader').hide();
                    // console.log(response.data)
                    $.notify(response.data.message, response.data.type);
                    if (response.data.type === 'success') {
                        // window.location.href = response.data.url;
                        this.nextStepTracking(response.data.value);
                    }
                })
                .catch(error => {
                    $('.app-loader').hide();
                    $.notify("Something wrong, please try again!", 'error');
                    console.log(error)
                })
        },
        submitFormData(data) {
            $('.app-loader').show();
            this.getdata[this.editIndex] = data;
            this.fields.data = this.getdata;
            this.fields.shipment_date = data.shipment_date;
            this.fields.remarks = data.remarks;
            this.fields.description = data.description;
            this.fields.zipper_uom = data.zipper_uom;
            this.tracking_no = '';
            axios.post('/merch/order-tracking', this.fields)
                .then(response => {
                    $('.app-loader').hide();
                    // console.log(response.data)
                    $.notify(response.data.message, response.data.type);
                    if (response.data.type === 'success') {
                        this.nextStepTracking(response.data.value);
                        // window.location.href = response.data.url;
                    }
                })
                .catch(error => {
                    $('.app-loader').hide();
                    $.notify("Something wrong, please try again!", 'error');
                    console.log(error)
                })
        },

        seletedDetailsOk() {
            const index = this.editIndex;
            this.getdata[index] = this.singleBom;
            if (this.singleBom.item_name === 'Thread') {
                this.getdata[index].total_value = this.singleBom.total_booking_value;
            }

            this.editIndex = '';
            $('.close').click();
        },

        singleDetailChange() {
            console.log('hi')
        },

        changeSupplier() {
            let supItem = this.attributes.supplier_items[this.fields.supplier_id];
            let supplierId = this.fields.supplier_id[0];
            // this.fields.booking_supplier_id = this.fields.supplier_id[0];
            this.changeBookingSupplier(supplierId)
            if (supItem !== undefined && supItem.includes('1')) {
                this.bookingCatFlag = true;
            } else {
                this.bookingCatFlag = false;
            }
        },
        changeBookingSupplier(supId) {
            let sup = this.attributes.booking_supplier.filter((item) => {
                return item.sup_id === supId;
            });
            if (sup.length > 0) {
                this.fields.booking_supplier_id = supId;
            } else {
                this.fields.booking_supplier_id = '';
            }
            // console.log(sup.length)
        },
        zipperOnLoadComponentCalcultation() {
            let total_booking_consumption = 0;
            let total_booking_price = 0;
            let total_unit_price = 0;
            let total_order_price = this.singleBom.orderDetails[0].orderBom.total_price;
            let total_item = 0;
            let total_consumption_item = 0;
            let total_booking_qty = 0;
            let total_booking_max_qty = 0;
            let total_booking_value = 0;
            // let size_measurements = [];
            // let actual_qty = 0;
            Object.values(this.singleBom.orderDetails[0].orderPo).forEach((po) => {

                Object.values(po.poSize).forEach((size) => {
                    if (size.size_length) {
                        if (parseFloat(size.unit_consumption) > 0) {

                            total_booking_consumption += parseFloat(size.unit_consumption);
                            total_consumption_item++;
                            if (parseFloat(size.booking_price) > 0) {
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

            this.singleBom.orderDetails[0].orderBom.total_booking_price = parseFloat(total_bk_price).toFixed(4);
            this.singleBom.orderDetails[0].orderBom.booking_unit_price = total_booking_qty > 0 ? parseFloat((total_booking_value > 0 ? parseFloat(total_booking_value) : 0) / parseInt(Math.round(total_booking_qty))).toFixed(4) : 0;
            this.singleBom.orderDetails[0].orderBom.total_price_variation = (parseFloat(total_order_price) - parseFloat(total_bk_price)).toFixed(4);
            this.singleBom.orderDetails[0].orderBom.total_booking_require_qty = parseInt(Math.round(total_booking_max_qty));
            this.singleBom.orderDetails[0].orderBom.total_booking_qty = parseInt(Math.round(total_booking_qty));
            // this.singleBom.orderDetails[0].orderBom.total_booking_actual_qty = parseInt(Math.round(actual_qty));
            this.singleBom.orderDetails[0].orderBom.total_booking_value = parseFloat(total_booking_value).toFixed(2);
            //    this.singleBom.orderDetails[0].size_details = size_measurements;
            // this.singleBom.orderDetails[0].orderBom.total_booking_req_value = (parseFloat(this.singleBom.orderDetails[0].orderBom.total_booking_require_qty) * parseFloat(total_u_price)).toFixed(4);
            this.singleBom.orderDetails[0].orderBom.total_booking_consumption = parseFloat(total_bk_consumption).toFixed(4);

        },
        changeBookingCategory() {
            if (this.fields.booking_category === 'Assort') {
                this.bookingPoFlag = true;
            } else {
                this.bookingPoFlag = false;
            }
        },
        nextStepTracking(trackingNo) {
            this.tracking_no = trackingNo;
            $("#addNewItemModal").modal('show');

        },
        sentCommercial() {
            axios.post('/merch/order-tracking-sent-commercial', { tracking_no: this.tracking_no }).then(response => {
                if (response.data.type === 'success') {
                    window.location.href = this.url + '/merch/order_sample_tracking';
                }
                $.notify(response.data.message, response.data.type);
            })
                .catch(error => {
                    this.errors = true;
                });
        },
        check_all_tracking_data() {
            if (this.check_all_order_tracking_data) {
                for (let i = 0; i < Object.values(this.orderList).length; i++) {
                    if (document.getElementById('item-' + this.orderList[i].id).disabled == false && document.getElementById('item-' + this.orderList[i].id).checked == false) {
                        document.getElementById('item-' + this.orderList[i].id).checked = true;
                        this.selectedItems.push(this.orderList[i]);
                    }
                }
            } else {
                for (let i = 0; i < Object.values(this.orderList).length; i++) {
                    if (document.getElementById('item-' + this.orderList[i].id).disabled == false) {
                        document.getElementById('item-' + this.orderList[i].id).checked = false;
                    }

                    for (let j = 0; j < Object.values(this.selectedItems).length; j++) {
                        if (this.selectedItems[j].id == this.orderList[i].id) {
                            this.selectedItems.splice(j, 1);
                        }

                    }
                }
            }
            this.calculate_total_garments();
        },
        calculate_total_garments() {
            if (Object.values(this.selectedItems).length > 0) {
                let total_gmt_qty = 0
                for (let j = 0; j < Object.values(this.selectedItems).length; j++) {
                    total_gmt_qty += parseInt(this.selectedItems[j].garments_qty) ?? null;
                }
                this.total_gmt_qty = total_gmt_qty;
            } else {
                this.total_gmt_qty = null;
            }
        }
    },
    mounted() {
        this.fields.shipment_date = this.attributes.date;
    }
}
</script>
<style scoped>
.form-control {
    line-height: 20px;
}

.fixed_making {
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

.modal-content {
    position: relative;
}

.modal-header {
    position: fixed;
    top: 0;
    right: 0;
    width: 100%;
    z-index: 999999;
    background: white;
}

.modal-body {
    padding-top: 0px;
    margin-top: 60px;
    height: 100%;
    overflow: scroll;
}

.modal-footer {
    position: fixed;
    bottom: 0;
    right: 0;
    width: 100%;
    z-index: 999999;
    background: white;
}

.sticky-heading {
    position: sticky;
    top: 62px;
    z-index: 999;
    background: #f0f0f0;
    box-shadow: 0 0.5px 1px 0px rgba(0, 0, 0, 0.2);

}

.has-float-label label,
.has-float-label>span {
    z-index: 0 !important;
}

.disable-color::after {
    background-color: #c8c8c8;
}
</style>

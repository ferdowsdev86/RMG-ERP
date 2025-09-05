<template>
    <div class="">
        <div class="col-md-12 px-0 mb-5" v-for="(singleBom,index) in singleBoms">
            <div class="row">
                <div class="col-sm-2 mb-3">
                    <div class="form-group has-float-label">
                        <input type="text" class="form-control" id="order-no" :value="singleBom.order_code"
                               placeholder="Order No" autocomplete="off" readonly/>
                        <label for="order-no">Order No</label>
                    </div>
                </div>
                <div class="col-sm-2 mb-3">
                    <div class="form-group has-float-label">
                        <input type="text" class="form-control" id="item-name" :value="singleBom.item_name"
                               placeholder="Item Name" readonly/>
                        <label for="item-name">Item Name</label>
                    </div>
                </div>

                <div class="col-sm-4 mb-3">
                    <div class="form-group has-float-label">
                        <input type="text" class="form-control" id="article" :value="singleBom.article_name"
                               placeholder="Article" readonly/>
                        <label for="article">Article </label>
                    </div>
                </div>
                <div class="col-sm-2 mb-3">
                    <div class="form-group has-float-label">
                        <input type="text" class="form-control" id="uom" :value="singleBom.uom" placeholder="UOM"
                               autocomplete="off" readonly/>
                        <label for="uom">UOM</label>
                    </div>
                </div>
                <div class="col-sm-2 mb-3">
                    <div class="form-group has-float-label">
                        <input type="text" class="form-control text-right" id="uom"
                               :value="parseFloat(singleBom.precost_unit_price).toFixed(4)" placeholder="UOM"
                               autocomplete="off" readonly/>
                        <label for="uom">Unit Price</label>
                    </div>
                </div>
                <div class="col-sm-2 mb-3">
                    <div class="form-group has-float-label">
                        <input type="text" class="form-control text-right" id="standard_size" autocomplete="off"
                               v-model="singleBom.standard_size" @input="setSizeWiseIncreasePrice()"/>
                        <label for="standard_size">Standard Size</label>
                    </div>
                </div>
                <div class="col-sm-2 mb-3">
                    <div class="form-group has-float-label">
                        <input type="text" class="form-control text-right" id="standard_price" autocomplete="off"
                               v-model="singleBom.standard_price" @input="setSizeWiseStandardPrice()"/>
                        <label for="standard_price">Standard Price</label>
                    </div>
                </div>
                <div class="col-sm-2 mb-3">
                    <div class="form-group has-float-label">
                        <input type="text" class="form-control text-right" id="increase_price" autocomplete="off"
                               v-model="singleBom.increase_price" @input="setSizeWiseIncreasePrice()"/>
                        <label for="increase_price">Increment Price (cm)</label>
                    </div>
                </div>
                <div class="col-sm-2 mb-3" style="z-index: 1001">
                    <div class="form-group has-float-label">
                        <v-select v-model="singleBom.uom_measurement_id" :options="uom" label="measurement_short_name"
                                  :reduce="(um) => um.id" placeholder="Choose UOM..." id="uom">
                            <template slot="option.hr_unit_id" slot-scope="option">
                                <div style="display: flex; align-items: baseline;">
                                    <p>{{ option.measurement_short_name }}</p>
                                </div>
                            </template>
                        </v-select>
                        <label for="increase_price">Measurement UOM</label>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group has-float-label">
                        <textarea v-model="singleBom.item_description" id="description" class="form-control py-0"
                                  rows="1"></textarea>
                        <label for="description">Description</label>
                    </div>
                </div>
            </div>
            <div class="row" style="height: 55vh; overflow: auto;">
                <table class="table table-bordered table-fixed table-head table-quick" id="itemList">
                    <thead>
                    <tr class="text-center active border">
                        <th class="vertical-align" style="z-index: 2">Tape Color</th>
                        <th class="vertical-align">Size</th>
                        <th class="vertical-align">Measurements</th>
                        <th class="vertical-align">
                            Teeth<br/>
                            Color
                        </th>
                        <th class="vertical-align" v-if="fields.buyer_id === '49'">
                            Teeth<br/>
                            Color Reference
                        </th>
                        <th class="vertical-align">
                            Puller<br/>
                            Color
                        </th>

                        <th class="vertical-align" v-if="fields.buyer_id === '49'">
                            Puller<br/>
                            Color Reference
                        </th>
                        <th class="vertical-align">Garment Qty</th>
                        <!-- <th class="vertical-align">Unit <br>Consumption</th>
                        <th class="vertical-align">Unit Price</th> -->
                        <!-- <th class="vertical-align">UOM</th> -->
                        <th class="vertical-align">
                            Booking <br/>
                            Consumption
                        </th>
                        <th class="vertical-align">Unit Price</th>
                        <th class="vertical-align">Total Price</th>
                        <th class="vertical-align">Price Variation</th>
                        <th class="vertical-align">Booked Qty</th>
                        <th class="vertical-align">Require Qty</th>
                        <th class="vertical-align">Booking Qty</th>
                        <!-- <th class="vertical-align">Require Value</th> -->
                        <th class="vertical-align">Booking Value</th>
                    </tr>
                    </thead>

                    <tbody class="xyz-body" v-for="(orderDeta, k) in singleBom.orderDetails" :key="k">
                    <tr>
                        <td colspan="3" class="sticky-heading"></td>
                        <td class="table-warning sticky-heading">
                            <input type="text" class="form-control bg-white" v-model="singleBom.teeth_color"
                                   @input="setTeethColor(index)"/>
                        </td>
                        <td class="table-warning sticky-heading" v-if="fields.buyer_id === '49'">
                            <input type="text" class="form-control bg-white" v-model="singleBom.teeth_color_reference"
                                   @input="setTeethColorReference(index)"/>
                        </td>
                        <td class="table-warning sticky-heading">
                            <input type="text" class="form-control bg-whtie" v-model="singleBom.puller_color"
                                   @input="setPullerColor(index)"/>
                        </td>
                        <td class="table-warning sticky-heading" v-if="fields.buyer_id === '49'">
                            <input type="text" class="form-control bg-whtie" v-model="singleBom.puller_color_reference"
                                   @input="setPullerColorReference(index)"/>
                        </td>
                        <td class="sticky-heading"></td>
                        <td class="text-right sticky-heading">
                            <a class="font-weight-bold text-primary" data-toggle="tooltip" data-placement="top" title=""
                               data-original-title="Total Unit Consumption">
                                {{ (parseFloat(singleBom.consumption) + parseFloat(singleBom.extra_qty)).toFixed(4) }}
                            </a>
                        </td>
                        <td class="text-right sticky-heading">
                            <a class="font-weight-bold text-primary" data-toggle="tooltip" data-placement="top" title=""
                               data-original-title="Total Unit Price">
                                {{ parseFloat(orderDeta.orderBom.precost_unit_price).toFixed(2) }}</a>
                        </td>
                        <td class="text-right sticky-heading">
                            <a class="font-weight-bold text-primary" data-toggle="tooltip" data-placement="top" title=""
                               data-original-title="Total Order Price">
                                {{ parseFloat(orderDeta.orderBom.total_price).toFixed(2) }}</a>
                        </td>
                        <td class="sticky-heading" colspan="3">
                            <span class="mx-3 highlight"><b class="">Prev. Booking Value: </b>{{ parseFloat(orderDeta.orderBom.previous_booking_value).toFixed(2) }}</span>
                            <span><b>Remaining Booking Value: </b>{{ orderDeta.orderBom.remaining_value }}</span>
                        </td>
                        <td class="sticky-heading text-center">
                            <a class="font-weight-bold text-primary" data-toggle="tooltip" data-placement="top" title=""
                               data-original-title="Total Costing Require Quantity">
                                {{ parseInt(Math.round(singleBom.precost_req_qty)) }}</a>
                        </td>
                        <td class="text-right sticky-heading">
                            <a class="font-weight-bold text-primary" data-toggle="tooltip" data-placement="top" title=""
                               data-original-title="Total Value">
                                {{ parseFloat(orderDeta.orderBom.total_booking_req_value).toFixed(2) }}</a>
                        </td>
                    </tr>

                    <template v-for="(d, ck) in orderDeta.orderPo">
                        <tr :key="ck" class="sticky-heading-2">
                            <td :colspan="fields.buyer_id === '49' ? 16 : 14" style="vertical-align: top !important;">
                                <template v-if="d.po_details.length">
                                    <strong>PO No. :</strong>{{ d.po_details.map(po => po.po_no).join(', ') }} &nbsp;&nbsp;&nbsp;
                                </template>
                                <strong>Color:</strong> <span v-if="fields.buyer_id === '68'">{{ d.color_name }} | {{
                                        d.remarks
                                    }} | {{ d.additional_color }}</span>
                                <span v-else>{{ d.color_name }}</span>
                            </td>
                        </tr>
                        <template v-for="(data, k) in d.poSize">
                            <tr :key="ck + '-' + k">
                                <td :class="d.tape_id ? 'table-warning' : 'table-danger'" v-if="k === 0"
                                    :rowspan="d.poSize.length"
                                    style="vertical-align: top !important; padding-top: 15px;">
                                    <v-select v-model="d.tape_id" :options="tapes" label="tape_color"
                                              :reduce="(tape) => tape.id" placeholder="Choose Tape Color..."
                                              id="item-thread-brand" style="width: 150px; background: white;">
                                    </v-select>
                                </td>
                                <td style="padding-top: 15px;">
                                    <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top"
                                       title="" v-bind:data-original-title="`${data.mr_product_size_name}`">
                                        {{ data.size_name }}
                                    </a>
                                </td>
                                <td style="padding-top: 15px;"
                                    :class="data.size_length ? 'table-warning' : 'table-danger'">
                                    <input type="text" class="form-control cursor-pointer bg-white text-center"
                                           @input="calculateAllData" v-model="data.size_length"/>
                                </td>
                                <td style="padding-top: 15px;" class="table-warning">
                                    <input type="text" class="form-control cursor-pointer bg-white"
                                           v-model="data.teeth_color"/>
                                </td>
                                <td style="padding-top: 15px;" class="table-warning" v-if="fields.buyer_id === '49'">
                                    <input type="text" class="form-control cursor-pointer bg-white"
                                           v-model="data.teeth_color_reference"/>
                                </td>
                                <td style="padding-top: 15px;" class="table-warning">
                                    <input type="text" class="form-control cursor-pointer bg-white"
                                           v-model="data.puller_color"/>
                                </td>
                                <td style="padding-top: 15px;" class="table-warning" v-if="fields.buyer_id === '49'">
                                    <input type="text" class="form-control cursor-pointer bg-white"
                                           v-model="data.puller_color_reference"/>
                                </td>
                                <td style="padding-top: 15px;" class="text-center">
                                    {{ parseInt(data.qty) }}
                                </td>

                                <td
                                    :class="
                                            data.unit_consumption_status === true
                                            ? 'table-danger'
                                            : 'table-warning'
                                        "
                                    style="padding-top: 15px;"
                                >
                                    <input
                                        type="text"
                                        step="any"
                                        :readonly="data.size_length && (parseInt(data.qty) >= 100) ? false : true"
                                        class="form-control cursor-pointer text-right bg-white"
                                        v-model="data.unit_consumption"
                                        @input="zipperBookingConsumption(
                                                data,
                                                data.qty,
                                                orderDeta,
                                                singleBom,
                                                d
                                            )
                                            "
                                    />
                                </td>

                                <td
                                    :class="
                                        data.booking_price_status === true
                                        ? 'table-danger'
                                        : 'table-warning'
                                    "
                                    style="padding-top: 15px;"
                                >
                                    <input
                                        type="text"
                                        step="any"
                                        :readonly="data.size_length ? false : true"
                                        class="form-control cursor-pointer text-right bg-white"
                                        v-model="data.booking_price"
                                        @input="zipperBookingPrice(data, orderDeta, singleBom, d)"
                                    />
                                </td>
                                <td style="padding-top: 15px;" class="text-right">
                                    {{ parseFloat(data.total_booking_price).toFixed(2) }}
                                </td>
                                <td style="padding-top: 15px;" class="text-right">
                                    {{ parseFloat(data.price_variation).toFixed(2) }}
                                </td>
                                <!-- <td class="text-center" style="padding-top: 15px;"> {{ parseInt(Math.round(data.req_qty)) }} </td> -->
                                <td class="text-center" style="padding-top: 15px;">
                                    {{ parseInt(Math.round(data.booked_qty)) }}
                                </td>

                                <td class="text-center" style="padding-top: 15px;">
                                    {{ parseInt(Math.round(data.booking_max_qty)) }}
                                </td>
                                <td
                                    :class="
                                            data.booking_qty_status === true
                                            ? 'table-danger'
                                            : 'table-warning'
                                        "
                                    style="padding-top: 15px;"
                                >
                                    <input
                                        type="number"
                                        step="any"
                                        :readonly="data.size_length ? false : true"
                                        class="form-control cursor-pointer text-center bg-white"
                                        v-model="data.booking_qty"
                                        @input="zipperBookingQty(data, orderDeta, singleBom, d)"
                                    />
                                </td>

                                <!-- <td class="text-right"  style="padding-top: 15px;">{{ parseFloat(data.total_require_value).toFixed(4) }}</td> -->
                                <td class="text-right" style="padding-top: 15px;">
                                    {{ parseFloat(data.booking_value).toFixed(2) }}
                                </td>
                            </tr>
                        </template>
                    </template>

                    <tr>
                        <td :colspan="fields.buyer_id === '49' ? 7 : 5" class="tsticky-bottom"><b>Total</b></td>
                        <td class="text-center tsticky-bottom">
                            <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title=""
                               data-original-title="Total Garment Quantity"> {{ parseInt(singleBom.garments_qty) }}</a>
                        </td>
                        <!-- <td class="text-center">
                            <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Unit Consumption" > {{ (parseFloat(singleBom.consumption) + parseFloat(singleBom.extra_qty)).toFixed(4) }}</a>
                        </td>
                        <td class="text-center">
                            <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Unit Price" > {{ parseFloat(singleBom.precost_unit_price).toFixed(4) }}</a>
                        </td>
                        <td class="text-center">
                            <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Order Price" > {{ parseFloat(orderDeta.orderBom.total_price).toFixed(4) }}</a>
                        </td> -->

                        <td class="text-right tsticky-bottom">
                            <a
                                class="font-weight-bold text-dark"
                                :class="
                                  parseFloat(singleBom.consumption) +
                                    parseFloat(singleBom.extra_qty) <
                                  parseFloat(orderDeta.orderBom.total_booking_consumption)
                                    ? 'text-danger'
                                    : 'text-dark'
                                "
                                data-toggle="tooltip"
                                data-placement="top"
                                title=""
                                data-original-title="Total Booking Consumption"
                            >
                                {{ parseFloat(orderDeta.orderBom.total_booking_consumption).toFixed(4) }}
                            </a>
                        </td>
                        <td class="text-right tsticky-bottom">
                            <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title=""
                               data-original-title="Total Booking Unit Price">
                                {{ parseFloat(orderDeta.orderBom.booking_unit_price).toFixed(2) }}</a>
                        </td>
                        <td class="text-right tsticky-bottom">
                            <a
                                class="font-weight-bold"
                                :class="
                                      parseFloat(orderDeta.orderBom.total_price).toFixed(2) <
                                      parseFloat(orderDeta.orderBom.total_booking_price)
                                        ? 'text-danger'
                                        : 'text-dark'
                                    "
                                data-toggle="tooltip"
                                data-placement="top"
                                title=""
                                data-original-title="Total Booking Price"
                            >
                                {{ parseFloat(orderDeta.orderBom.total_booking_price).toFixed(2) }}
                            </a>
                        </td>
                        <td class="text-right tsticky-bottom">
                            <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title=""
                               data-original-title="Total Price Variation">
                                {{ parseFloat(orderDeta.orderBom.total_price_variation).toFixed(2) }}</a>
                        </td>
                        <td class="text-center tsticky-bottom">
                            <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title=""
                               data-original-title="Total Booked Qty">
                                {{ totalBookedQtyCalculation(orderDeta.orderPo) }}
                            </a>
                        </td>
                        <td class="text-center tsticky-bottom">
                            <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title=""
                               data-original-title="Total Booking Require Qty">
                                {{ parseInt(Math.round(orderDeta.orderBom.total_booking_require_qty)) }}
                            </a>
                        </td>
                        <td class="text-center tsticky-bottom">
                            <a
                                class="font-weight-bold"

                                data-toggle="tooltip"
                                data-placement="top"
                                title=""
                                data-original-title="Total Booking Qty"
                            >
                                <!-- {{ parseInt(Math.round(orderDeta.orderBom.total_booking_actual_qty)) }} -->
                                {{ parseInt(Math.round(orderDeta.orderBom.total_booking_qty)) }}
                            </a>
                            <!-- <b style="color:#3f414d;">+ {{ parseInt(Math.round(orderDeta.orderBom.total_booking_qty)) - parseInt(Math.round(orderDeta.orderBom.total_booking_actual_qty)) }}</b> -->

                            <br>
                            <!-- <b style="color:#3f414d;"> {{ parseInt(Math.round(orderDeta.orderBom.total_booking_qty)) }} </b> -->
                        </td>
                        <!-- <td class="text-center tsticky-bottom">
                            <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Require Value" > {{ parseFloat(orderDeta.orderBom.total_booking_req_value).toFixed(4) }}</a>
                        </td> -->
                        <td class="text-right tsticky-bottom">
                            <a class="font-weight-bold"
                               :class="parseFloat(orderDeta.orderBom.remaining_value) < parseFloat(orderDeta.orderBom.total_booking_value) ? 'text-danger' : ''"
                               data-toggle="tooltip" data-placement="top" title=""
                               data-original-title="Total Booking Value">
                                {{ parseFloat(orderDeta.orderBom.total_booking_value).toFixed(2) }}</a>
                        </td>
                    </tr>

                    </tbody>
                </table>
            </div>
            <hr>
        </div>
        <div class="row pt-5">
            <div class="col-xs-12 col-sm-2 pr0">
                <div class="form-group has-float-label mb-0">
                    <textarea v-model="bookingInfo.remarks" id="remarks" class="form-control" rows="1"></textarea>
                    <label for="remarks">Remarks</label>
                </div>
            </div>
            <div class="col-xs-12 col-sm-2">
                <div class="form-group has-float-label has-required mb-0">
                    <input type="number" class="form-control" id="totalGarmentQty" placeholder=" Total Garment Qty"
                           :value="totalGarmentQty" readonly/>
                    <label for="totalGarmentQty"> Total Garment Qty</label>
                </div>
            </div>
            <div class="col-xs-12 col-sm-2">
                <div class="form-group has-float-label has-required mb-0">
                    <input type="number" class="form-control" id="totalBookingQty" placeholder=" Total Booking Qty"
                           :value="totalBookingQty" readonly/>
                    <label for="totalBookingQty"> Total Booking Qty</label>
                </div>
            </div>
            <div class="col-xs-12 col-sm-2">
                <div class="form-group has-float-label has-required mb-0">
                    <input type="number" class="form-control"
                           id="finalTotalBookingValue"
                           placeholder=" Total Booking Value"
                           v-model="totalBookingValue"/>
                    <label for="finalTotalBookingValue"> Total Booking Value</label>
                </div>
            </div>
            <div class="col-xs-12 col-sm-2">
                <div class="form-group has-float-label has-required mb-0">
                    <input type="date" class="form-control" id="piDate" placeholder=" Shipment Date"
                           v-model="bookingInfo.shipment_date" required/>
                    <label for="piDate"> Shipment Date</label>
                </div>
            </div>
            <div class='col-sm-2' v-if="typeof fields.supplier_type != 'undefined' && fields.supplier_type == 'Local'">
                <div class="custom-control custom-checkbox custom-control-inline move-checkbox" >
                    <input type="checkbox" class="custom-control-input" id="auto-pi-create" v-model="fields.auto_pi">
                    <label class="custom-control-label control-labelbox text-red" for="auto-pi-create" style="padding-left:22px;">Generate auto PI & send to store</label>
                </div>
            </div>
            <div class="pr0" :class="typeof fields.supplier_type != 'undefined' && fields.supplier_type == 'Local'?'col-sm-12 pull-right':'col-sm-2'">
                <div class="submit-invoice invoice-save-btn pull-right">
                    <button type="button" class="btn btn-outline-success" @click="submitForm()"><i
                        class="fa fa-save"></i> Save
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "ZipperComponent",
    props: ["singleBoms", "tapes", "fields", "uom", "article_measurements"],
    data() {
        return {
            brand: "",
            texModal: "",
            texCountArray: [0, 1],
            comsumptionFlag: false,
            priceFlag: false,
            qtyFlag: false,
            bookingValueFlag: false,
            bookingInfo: {},
            final_total_booking_value: null
        };
    },
    created() {
        setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
        this.bookingInfo.shipment_date = this.fields.shipment_date;
        this.bookingInfo.remarks = this.fields.remarks;
        this.autoStandardSizeIncrement();
    },
    methods: {
        autoStandardSizeIncrement() {
            if (this.fields.buyer_id == '68') {
                this.singleBoms.map(singleBom => {
                    const measurement = this.article_measurements[singleBom.mr_article_id];
                    singleBom.standard_size = measurement ? measurement.standard_size : '';
                    singleBom.standard_price = measurement ? measurement.standard_price : '';
                    singleBom.increase_price = measurement ? measurement.increment_price : '';
                })

                this.setSizeWiseStandardPrice();
                this.setSizeWiseIncreasePrice();
            }
        },
        submitForm() {
            let flag = 0;
            /*if (this.comsumptionFlag) {
                $.notify("The booking consumption can't exceed the unit consumption!", "error");
                flag = 1;
            }*/
            // if (this.priceFlag) {
            //     $.notify("The booking price can't exceed the unit price!", "error");
            //     flag = 1;
            // }
            // if (this.qtyFlag || (parseInt(Math.round( this.singleBom.orderDetails[0].orderBom.total_booking_actual_qty)) > parseInt(Math.round(this.singleBom.precost_req_qty)))) {
            //     $.notify("The booking qty can't exceed the costing required qty!", "error");
            //     flag = 1;
            // }
            // if (this.bookingValueFlag || (parseFloat(this.singleBom.orderDetails[0].orderBom.total_booking_req_value ) < parseFloat( this.singleBom.orderDetails[0].orderBom.total_booking_value))) {
            //     $.notify("The total booking value can't exceed the total costing value!", "error");
            //     flag = 1;
            // }
            let over_booking_value = 0;

            this.singleBoms.forEach(details => {
                if (Array.isArray(details.orderDetails)) {
                  details.orderDetails.forEach(orderDeta => {
                    const bom = orderDeta.orderBom;
                    if (
                      bom &&
                      parseFloat(bom.total_booking_value) > parseFloat(bom.remaining_value)
                    ) {
                      over_booking_value++;
                      $.notify(
                        `The order ${bom.order_code} booking value ${parseFloat(bom.total_booking_value)} can't be greater than remaining value ${parseFloat(bom.remaining_value)}!`,
                        'error'
                      );
                    }
                  });
                }
            });

            if (over_booking_value > 0) {
              flag = 1;
              return;
            }
            if(flag === 0){
                if(typeof this.fields.auto_pi != 'undefined' && this.fields.auto_pi != '' && this.fields.auto_pi === true){
                    if (confirm("Are you sure you want to create auto PI?")) {
                        flag = 0;
                    }else{
                        flag = 1;
                    }
                }
            }
            if (flag === 0) {
                // this.bookingInfo.totalGarmentQty = this.totalGarmentQty
                this.bookingInfo.totalBookingQty = this.totalBookingQty
                this.bookingInfo.totalBookingRequireQty = this.totalBookingRequireQty
                this.bookingInfo.totalBookingValue = this.final_total_booking_value
                this.bookingInfo.singleBoms = this.singleBoms
                this.bookingInfo.zipper_uom = this.fields.zipper_uom
                this.$emit("submitForm", this.bookingInfo);
            }else{
                $.notify("Something wrong, please try again", 'error');
            }
        },
        totalBookedQtyCalculation(orderPo) {
             return parseInt(Math.round(orderPo.reduce((total, po) => total + po.poSize.reduce((subTotal, poSize) => subTotal + poSize.booked_qty, 0), 0)));
        },
        zipperBookingConsumption(data, gQty, orderDeta, singleBom, d) {
            if (!data.size_length) {
                $.notify("Please enter size measurement first!", "error");
            } else {
                if (isNaN(data.unit_consumption) || parseFloat(data.unit_consumption) < 0) {
                    data.unit_consumption = order_consumption;
                    $.notify("Booking consumption must be numeric value and greater than 0!", "error");
                }

                data.req_qty = parseInt(Math.round((data.unit_consumption > 0 ? parseFloat(data.unit_consumption) : 0) * gQty));
                data.booking_qty = Math.max(0, parseFloat(data.req_qty || 0) - parseFloat(data.booked_qty || 0));
                data.booking_max_qty = data.booking_qty;
                let total_value = parseFloat((data.booking_price > 0 ? parseFloat(data.booking_price) : 0) * (data.booking_qty > 0 ? parseFloat(data.booking_qty) : 0)).toFixed(2);
                data.total_booking_price = parseFloat((data.booking_price > 0 ? parseFloat(data.booking_price) : 0) * (data.unit_consumption > 0 ? parseFloat(data.unit_consumption) : 0)).toFixed(2);
                data.price_variation = parseFloat((orderDeta.orderBom.total_price > 0 ? parseFloat(orderDeta.orderBom.total_price) : 0) - (data.total_booking_price > 0 ? parseFloat(data.total_booking_price) : 0)).toFixed(2);
                data.total_value = parseFloat(total_value).toFixed(2);
                data.booking_value = data.total_value;
                let total_require_value = (data.booking_price > 0 ? parseFloat(data.booking_price) : 0) * (data.booking_max_qty > 0 ? parseFloat(data.booking_max_qty) : 0);
                data.total_require_value = parseFloat(total_require_value).toFixed(2);

                this.calculateAllData();

            }
        },
        zipperBookingPrice(data, orderDeta, singleBom, d) {
            if (!data.size_length) {
                $.notify("Please enter size measurement first!", "error");
            } else {
                const precost_unit_price = parseFloat(singleBom.precost_unit_price);
                if (isNaN(data.booking_price) || parseFloat(data.booking_price) < 0) {
                    data.booking_price = precost_unit_price;
                    $.notify("Booking price must be numeric value and greater than 0!", "error");
                }

                let total_require_value = (data.booking_price > 0 ? parseFloat(data.booking_price) : 0) * (data.booking_max_qty > 0 ? parseFloat(data.booking_max_qty) : 0);
                data.total_require_value = parseFloat(total_require_value).toFixed(2);
                data.total_booking_price = parseFloat((data.booking_price > 0 ? parseFloat(data.booking_price) : 0) * (data.unit_consumption > 0 ? parseFloat(data.unit_consumption) : 0)).toFixed(2);
                data.price_variation = parseFloat((orderDeta.orderBom.total_price > 0 ? parseFloat(orderDeta.orderBom.total_price) : 0) - (data.total_booking_price > 0 ? parseFloat(data.total_booking_price) : 0)).toFixed(2);
                let total_value = (data.booking_price > 0 ? parseFloat(data.booking_price) : 0) * (data.booking_qty > 0 ? parseFloat(data.booking_qty) : 0);
                data.total_value = parseFloat(total_value).toFixed(2);
                data.booking_value = parseFloat(total_value).toFixed(2);
                this.calculateAllData();
            }
        },
        zipperBookingQty(data, orderDeta, singleBom, d) {
            if (!data.size_length) {
                $.notify("Please enter size measurement first!", "error");
            } else {
                if (isNaN(data.booking_qty) || parseInt(data.booking_qty) < 0) {
                    data.booking_qty = parseInt(Math.round((data.unit_consumption > 0 ? parseFloat(data.unit_consumption) : 0) * (data.qty > 0 ? parseFloat(data.qty) : 0)));
                    $.notify("Booking qty must be numeric value and greater than 0!", "error");
                }
                let total_value = (data.booking_price > 0 ? parseFloat(data.booking_price) : 0) * (data.booking_qty > 0 ? parseInt(data.booking_qty) : 0);
                data.total_value = parseFloat(total_value).toFixed(2);
                data.booking_value = parseFloat(total_value).toFixed(2);
                this.calculateAllData();
            }
        },

        setSizeWiseStandardPrice() {
            this.singleBoms.map((singleBom, index) => {
                let price = parseFloat(singleBom.standard_price) > 0 ? parseFloat(singleBom.standard_price) : 0;
                Object.values(singleBom.orderDetails[0].orderPo).forEach((po) => {
                    Object.values(po.poSize).forEach((size) => {
                        if (size.size_length) {
                            if (parseFloat(size.unit_consumption) > 0) {
                                if (parseFloat(size.size_length) === parseFloat(singleBom.standard_size)) {
                                    size.booking_price = parseFloat(price).toFixed(2);
                                    size.total_booking_price = parseFloat((parseFloat(size.unit_consumption) > 0 ? parseFloat(size.unit_consumption) : 0) * (parseFloat(size.booking_price) > 0 ? parseFloat(size.booking_price) : 0)).toFixed(2);
                                    size.price_variation = parseFloat((singleBom.orderDetails[0].orderBom.total_price > 0 ? parseFloat(singleBom.orderDetails[0].orderBom.total_price) : 0) - (size.total_booking_price > 0 ? parseFloat(size.total_booking_price) : 0)).toFixed(2);
                                    size.booking_value = parseFloat(parseFloat(size.booking_price) * parseInt(size.booking_qty)).toFixed(2);
                                }
                            }
                        }
                    });
                });
            })
            this.calculateAllData();
        },
        setSizeWiseIncreasePrice() {
            this.singleBoms.map((singleBom, index) => {
                if (parseFloat(singleBom.standard_price) > 0 && singleBom.standard_size) {
                    let increment_value = parseFloat(singleBom.increase_price) > 0 ? parseFloat(singleBom.increase_price).toFixed(2) : 0;
                    let price = parseFloat(singleBom.standard_price) > 0 ? parseFloat(singleBom.standard_price) : 0;
                    if (increment_value > 0) {
                        Object.values(singleBom.orderDetails[0].orderPo).forEach((po) => {
                            Object.values(po.poSize).forEach((size) => {
                                if (size.size_length) {
                                    if (parseFloat(size.unit_consumption) > 0) {
                                        if (parseFloat(size.size_length) !== parseFloat(singleBom.standard_size) && parseFloat(size.size_length) > parseFloat(singleBom.standard_size)) {
                                            let size_difference = (parseFloat(size.size_length) - parseFloat(singleBom.standard_size)).toFixed(2);
                                            size.booking_price = (parseFloat(price) + (parseFloat(size_difference) * parseFloat(increment_value))).toFixed(2);
                                            size.total_booking_price = parseFloat((parseFloat(size.unit_consumption) > 0 ? parseFloat(size.unit_consumption) : 0) * (parseFloat(size.booking_price) > 0 ? parseFloat(size.booking_price) : 0)).toFixed(2);
                                            size.price_variation = parseFloat((singleBom.orderDetails[0].orderBom.total_price > 0 ? parseFloat(singleBom.orderDetails[0].orderBom.total_price) : 0) - (size.total_booking_price > 0 ? parseFloat(size.total_booking_price) : 0)).toFixed(2);
                                            size.booking_value = parseFloat(parseFloat(size.booking_price) * parseInt(size.booking_qty)).toFixed(2);
                                        }
                                    }
                                }
                            });
                        });
                        this.calculateAllData();
                    } else {
                        this.setSizeWiseStandardPrice();
                    }
                }
            })
        },
        setTeethColor(index) {
            this.singleBoms[index].orderDetails[0].orderPo.map((po) => po.poSize.map((size) => size.teeth_color = this.singleBoms[index].teeth_color));
        },
        setTeethColorReference(index) {
            this.singleBoms[index].orderDetails[0].orderPo.map((po) => po.poSize.map((size) => size.teeth_color_reference = this.singleBoms[index].teeth_color_reference));
        },
        setPullerColor(index) {
            this.singleBoms[index].orderDetails[0].orderPo.map((po) => po.poSize.map((size) => size.puller_color = this.singleBoms[index].puller_color));
        },
        setPullerColorReference(index) {
            this.singleBoms[index].orderDetails[0].orderPo.map((po) => po.poSize.map((size) => size.puller_color_reference = this.singleBoms[index].puller_color_reference));
        },


        calculateAllData() {
            this.singleBoms.map((singleBom, index) => {
                const order_consumption = parseFloat(singleBom.consumption) + parseFloat(singleBom.extra_qty);
                let total_booking_consumption = 0;
                let total_booking_price = 0;
                let total_unit_price = 0;
                let total_order_price = singleBom.orderDetails[0].orderBom.total_price;
                let total_item = 0;
                let total_consumption_item = 0;
                let total_booking_qty = 0;
                let total_booking_max_qty = 0;
                let total_booking_value = 0;
                // let size_measurements = [];
                // let actual_qty = 0;


                Object.values(singleBom.orderDetails[0].orderPo).forEach((po) => {
                    Object.values(po.poSize).forEach((size) => {
                        if (size.size_length && parseFloat(size.unit_consumption) > 0) {

                            if (parseFloat(size.booking_price) > 0 && parseInt(size.booking_qty) > 0) {
                                total_booking_consumption += parseFloat(size.unit_consumption);
                                total_consumption_item++;
                                total_booking_price += parseFloat(size.unit_consumption) * parseFloat(size.booking_price);
                                total_unit_price += parseFloat(size.booking_price);
                                total_booking_value += parseFloat(size.booking_value);
                                total_item++;
                            } else {
                                total_booking_price += 0;
                            }
                            total_booking_qty += size.booking_qty ? parseInt(size.booking_qty) : 0;
                            total_booking_max_qty += size.booking_max_qty ? parseInt(size.booking_max_qty) : 0;
                        }
                    });

                });

                const total_bk_price = total_item > 0 ? total_booking_price / total_item : 0;
                const total_u_price = total_item > 0 ? total_unit_price / total_item : 0;
                const total_bk_consumption = total_consumption_item > 0 ? total_booking_consumption / total_consumption_item : 0;

                singleBom.orderDetails[0].orderBom.total_booking_price = parseFloat(total_bk_price).toFixed(2);
                singleBom.orderDetails[0].orderBom.booking_unit_price = total_booking_qty > 0 ? parseFloat((total_booking_value > 0 ? parseFloat(total_booking_value) : 0) / parseInt(Math.round(total_booking_qty))).toFixed(2) : 0;
                singleBom.orderDetails[0].orderBom.total_price_variation = (parseFloat(total_order_price) - parseFloat(total_bk_price)).toFixed(2);
                singleBom.orderDetails[0].orderBom.total_booking_require_qty = parseInt(Math.round(total_booking_max_qty));
                singleBom.orderDetails[0].orderBom.total_booking_qty = parseInt(Math.round(total_booking_qty));
                // singleBom.orderDetails[0].orderBom.total_booking_actual_qty = parseInt(Math.round(actual_qty));
                singleBom.orderDetails[0].orderBom.total_booking_value = parseFloat(total_booking_value).toFixed(2);
                singleBom.orderDetails[0].orderBom.total_booking_consumption = parseFloat(total_bk_consumption).toFixed(4);
                // singleBom.orderDetails[0].size_details = size_measurements;
                // if (parseInt(Math.round(this.singleBom.precost_req_qty)) < parseInt(actual_qty)) {

                //     this.qtyFlag = true;
                //     // $.notify("Total Booking qty must be less than or equal to total required booking qty!", "error");
                // } else {
                //     this.qtyFlag = false;
                // }
                if (parseFloat(total_bk_price).toFixed(4) > parseFloat(total_order_price).toFixed(4)) {
                    this.priceFlag = true;
                    // $.notify("Total booking price must be less than or equal to total order price!", "error");
                } else {
                    this.priceFlag = false;
                }
                //  if(parseFloat(this.singleBom.orderDetails[0].orderBom.total_booking_req_value ) < parseFloat( this.singleBom.orderDetails[0].orderBom.total_booking_value))
                // {
                //     this.bookingValue = true;
                // }else{
                //     this.bookingValue = false;
                // }
                // console.log('bk_value = '+this.bookingValue);
                if (parseFloat(total_bk_consumption).toFixed(4) > parseFloat(order_consumption).toFixed(4)) {
                    this.comsumptionFlag = true;
                    // $.notify("Total booking consumption must be less than or equal to total unit consumption!", "error");
                } else {
                    this.comsumptionFlag = false;
                }

            })
        },
    },
    computed: {
        totalGarmentQty() {
            return parseInt(this.singleBoms.reduce((total, {garments_qty}) => total + garments_qty, 0))
        },
        totalBookingQty() {
            return parseInt(Math.round(this.singleBoms.reduce((total, singleBom, index) => total + singleBom.orderDetails[0].orderBom.total_booking_qty, 0)))
        },
        totalBookingRequireQty() {
            return parseInt(Math.round(this.singleBoms.reduce((total, singleBom, index) => total + singleBom.orderDetails[0].orderBom.total_booking_require_qty, 0)))
        },
        totalBookingValue: {
            get() {
                return this.final_total_booking_value = parseFloat(this.singleBoms.reduce((total, singleBom, index) => parseFloat(total) + parseFloat(singleBom.orderDetails[0].orderBom.total_booking_value), 0.00)).toFixed(2);
            },
            set(newValue) {
                const new_value = parseFloat(newValue);
                const totalBookingValue = parseFloat(this.totalBookingValue);
                if ((new_value <= (totalBookingValue + 1.00)) && (new_value >= (Math.abs(totalBookingValue - 1.00)))) {
                    return this.final_total_booking_value = newValue;
                } else {
                    $.notify("The booking value can't difference <> 1", 'error');
                    return this.final_total_booking_value = this.totalBookingValue;
                }
            }
        }
    },
};
</script>

<style scoped>
.sticky-heading {
    position: sticky;
    top: 62px;
    z-index: 1000;
    background: #fff;
}

.sticky-heading-2 {
    position: sticky;
    top: 104px;
    z-index: 999;
    background: #ceebee;
}

.tsticky-bottom {
    background: white;
    position: sticky;
    bottom: 0;
    box-shadow: 0 1px 2px 1px rgb(0 0 0 / 40%);
    color: #000;
    z-index: 1000;
}
</style>

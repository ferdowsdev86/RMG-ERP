<template>
    <div class="col-md-12 px-0">
        <div class="row">
            <div class="col-xs-12 col-sm-2">
                <div class="form-group has-float-label has-required">
                    <input type="text" class="form-control" id="pi-no"
                        placeholder="Enter PI Number..." v-model="singleBom.pi_no" required
                        autocomplete="off" />
                    <label for="pi-no">PI No.</label>
                </div>
            </div>
            <div class="col-xs-12 col-sm-2">
                <div class="form-group has-float-label has-required">
                    <input type="date" class="form-control" id="piDate" placeholder="PI Date"
                        v-model="singleBom.pi_date" required />
                    <label for="piDate">PI Date</label>
                </div>
            </div>
            <div class="col-sm-2">
                <div class="form-group has-float-label has-required">
                    <v-select v-model="singleBom.pi_category" :options="pi_categories"
                        placeholder="Choose PI Category..." id="pi-category"> </v-select>
                    <label for="pi-category">PI Category </label>
                </div>
            </div>
            <div class="col-sm-2" style="z-index: 9999999;">
                <div class="form-group has-float-label has-required">
                    <v-select v-model="singleBom.ship_mode" :options="ship_modes"
                        label="shipping_mode_name"
                        :reduce="shipping_mode_name=>shipping_mode_name.id"
                        placeholder="Choose shipping mode..." id="ship-mode">
                        <template slot="option.id" slot-scope="option">
                            <div style="display: flex; align-items: baseline;">
                                <p>{{ option.shipping_mode_name }}</p>
                            </div>
                        </template>
                    </v-select>
                    <label for="ship-mode">Ship Mode </label>
                </div>
            </div>

            <div class="col-xs-12 col-sm-2">
                <div class="form-group has-float-label mb-0">
                    <input type="file" class="form-control" id="pi-file" placeholder="PI file"
                        @change="fileChange" />
                    <label for="pi-file">PI Upload</label>
                </div>
            </div>
            <div class="col-xs-12 col-sm-2">
                <div class="form-group has-float-label mb-0">
                    <input type="text" class="form-control" id="hs_code"
                        v-model="singleBom.hs_code" />
                    <label for="hs_code">HS Code</label>
                </div>
            </div>
            <div class="col-sm-2">
                <div class="form-group has-float-label">
                    <input type="text" class="form-control" id="order-no" :value="singleBom.order_code" placeholder="Order No" autocomplete="off" readonly />
                    <label for="order-no">Order No</label>
                </div>
            </div>
            <div class="col-sm-2">
                <div class="form-group has-float-label">
                    <input type="text" class="form-control" id="item-name" :value="singleBom.item_name" placeholder="Item Name" readonly />
                    <label for="item-name">Item Name</label>
                </div>
            </div>

            <div class="col-sm-4">
                <div class="form-group has-float-label">
                    <input type="text" class="form-control" id="article" :value="singleBom.article_name" placeholder="Article" readonly />
                    <label for="article">Article </label>
                </div>
            </div>
            <div class="col-sm-2 ">
                <div class="form-group has-float-label">
                    <input type="text" class="form-control" id="uom" :value="singleBom.uom" placeholder="UOM" autocomplete="off" readonly />
                    <label for="uom">UOM</label>
                </div>
            </div>
            <div class="col-sm-2">
                <div class="form-group has-float-label">
                    <input type="text" class="form-control text-right" id="uom" :value="parseFloat(singleBom.precost_unit_price).toFixed(4)" placeholder="UOM" autocomplete="off" readonly />
                    <label for="uom">Unit Price</label>
                </div>
            </div>
            <div class="col-sm-2">
                <div class="form-group has-float-label">
                    <input type="text" class="form-control text-right" id="standard_size" autocomplete="off" v-model="singleBom.standard_size" @input="setSizeWiseIncreasePrice()" />
                    <label for="standard_size">Standard Size</label>
                </div>
            </div>
            <div class="col-sm-2">
                <div class="form-group has-float-label">
                    <input type="text" class="form-control text-right" id="standard_price" autocomplete="off" v-model="singleBom.standard_price" @input="setSizeWiseStandardPrice()" />
                    <label for="standard_price">Standard Price</label>
                </div>
            </div>
            <div class="col-sm-2">
                <div class="form-group has-float-label">
                    <input type="text" class="form-control text-right" id="increase_price" autocomplete="off" v-model="singleBom.increase_price" @input="setSizeWiseIncreasePrice()" />
                    <label for="increase_price">Increment Price (cm)</label>
                </div>
            </div>
            <div class="col-sm-2" style="z-index: 999999;">
                <div class="form-group has-float-label">
                    <v-select v-model="fields.zipper_uom" :options="uom" label="measurement_short_name" :reduce="(um) => um.id" placeholder="Choose UOM..." id="uom">
                        <template slot="option.hr_unit_id" slot-scope="option">
                            <div style="display: flex; align-items: baseline;">
                                <p>{{ option.measurement_short_name }}</p>
                            </div>
                        </template>
                    </v-select>
                    <label for="increase_price">Measurement UOM</label>
                </div>
            </div>
            <div class="col-sm-2" style="z-index: 999999;">
                <div  class="form-group has-float-label">
                    <v-select class="select-data" v-model="fields.block_pi_id" :options="block_pi"
                        label="pi_no" :reduce="(pi) => pi.id" @input="select_block_pi"
                        placeholder="Choose Block PI..."></v-select>

                    <label for="block_pi"> Block PI </label>
                </div>
            </div>
            <div class="col-xs-12 col-sm-2" style="z-index: 999999;">
                <div  class="form-group has-float-label has-required">
                    <v-select id="sales_contract" class="select-data" v-model="contract_id" :options="sales_contract"
                        label="lc_contract_no" :reduce="(contract) => contract.id" placeholder="Choose Sales Contract..."></v-select>

                    <label for="sales_contract"> Sales Contract </label>
                </div>
            </div>
        </div>
        <div class="row" style="height: 55vh; overflow: scroll;">
            <table class="table table-bordered table-fixed table-head table-quick" id="itemList">
                <thead>
                    <tr class="text-center active">
                        <th class="vertical-align">Tape Color</th>
                        <th class="vertical-align">Size</th>
                        <th class="vertical-align">Measurements</th>
                        <th class="vertical-align">
                            Teeth<br />
                            Color
                        </th>
                        <th class="vertical-align" v-if="fields.buyer_id === '49'">
                            Teeth<br />
                            Color Reference
                        </th>
                        <th class="vertical-align">
                            Puller<br />
                            Color
                        </th>

                        <th class="vertical-align" v-if="fields.buyer_id === '49'">
                            Puller<br />
                            Color Reference
                        </th>
                        <th class="vertical-align">Garment Qty</th>
                        <!-- <th class="vertical-align">Unit <br>Consumption</th>
                        <th class="vertical-align">Unit Price</th> -->
                        <!-- <th class="vertical-align">UOM</th> -->
                        <th class="vertical-align">
                            Booking <br />
                            Consumption
                        </th>
                        <th class="vertical-align">Unit Price</th>
                        <th class="vertical-align">Total Price</th>
                        <th class="vertical-align">Price Variation</th>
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
                            <input type="text" class="form-control bg-white" v-model="singleBom.teeth_color" @input="setTeethColor()" />
                        </td>
                        <td class="table-warning sticky-heading" v-if="fields.buyer_id === '49'">
                            <input type="text" class="form-control bg-white" v-model="singleBom.teeth_color_reference" @input="setTeethColorReference()" />
                        </td>
                        <td class="table-warning sticky-heading">
                            <input type="text" class="form-control bg-whtie" v-model="singleBom.puller_color" @input="setPullerColor()" />
                        </td>
                        <td class="table-warning sticky-heading" v-if="fields.buyer_id === '49'">
                            <input type="text" class="form-control bg-whtie" v-model="singleBom.puller_color_reference" @input="setPullerColorReference()" />
                        </td>
                        <td class="sticky-heading"></td>
                        <td class="text-right sticky-heading">
                            <a class="font-weight-bold text-primary" data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Unit Consumption">
                                {{ ( parseFloat(singleBom.consumption) + parseFloat(singleBom.extra_qty) ).toFixed(4) }}
                            </a>
                        </td>
                        <td class="text-right sticky-heading">
                            <a class="font-weight-bold text-primary" data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Unit Price"> {{ parseFloat(orderDeta.orderBom.precost_unit_price).toFixed(4) }}</a>
                        </td>
                        <td class="text-right sticky-heading">
                            <a class="font-weight-bold text-primary" data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Order Price"> {{ parseFloat(orderDeta.orderBom.total_price).toFixed(4) }}</a>
                        </td>
                        <td class="sticky-heading"></td>
                        <td class="sticky-heading text-center"></td>
                        <td class="sticky-heading text-center">
                            <a class="font-weight-bold text-primary" data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Costing Require Quantity"> {{ parseInt(Math.round(singleBom.precost_req_qty)) }}</a>
                        </td>
                        <td class="text-right sticky-heading">
                            <a class="font-weight-bold text-primary" data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Value"> {{ parseFloat( orderDeta.orderBom.total_booking_req_value ).toFixed(2) }}</a>
                        </td>
                    </tr>

                    <template v-for="(d, ck) in orderDeta.orderPo">
                        <tr :key="ck" class="sticky-heading-2">
                            <td :colspan="fields.buyer_id === '49' ? 15 : 13" style="vertical-align: top !important;">
                                <span v-if="fields.buyer_id === '68'">{{ d.color_name }} | {{ d.remarks }} | {{ d.additional_color }}</span>
                                <span v-else>{{ d.color_name }}</span>
                            </td>
                        </tr>
                        <template v-for="(data, k) in d.poSize">
                            <tr :key="ck + '-' + k">
                                <td :class="d.tape_id ? 'table-warning' : 'table-danger'" v-if="k === 0" :rowspan="d.poSize.length" style="vertical-align: top !important; padding-top: 15px;">
                                    <v-select v-model="d.tape_id" :options="tapes" label="tape_color" :reduce="(tape) => tape.id" placeholder="Choose Tape Color..." id="item-thread-brand" style="width: 150px; background: white;">
                                    </v-select>
                                </td>
                                <td style="padding-top: 15px;">
                                     <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title="" v-bind:data-original-title="`${data.mr_product_size_name}`">
                                    {{ data.size_name }}
                                     </a>
                                </td>
                                <td style="padding-top: 15px;" :class="data.size_length ? 'table-warning' : 'table-danger'">
                                    <input type="text" class="form-control cursor-pointer bg-white" @input="calculateAllData" v-model="data.size_length" />
                                </td>
                                <td style="padding-top: 15px;" class="table-warning">
                                    <input type="text" class="form-control cursor-pointer bg-white" v-model="data.teeth_color" />
                                </td>
                                <td style="padding-top: 15px;" class="table-warning" v-if="fields.buyer_id === '49'">
                                    <input type="text" class="form-control cursor-pointer bg-white" v-model="data.teeth_color_reference" />
                                </td>
                                <td style="padding-top: 15px;" class="table-warning">
                                    <input type="text" class="form-control cursor-pointer bg-white" v-model="data.puller_color" />
                                </td>
                                <td style="padding-top: 15px;" class="table-warning" v-if="fields.buyer_id === '49'">
                                    <input type="text" class="form-control cursor-pointer bg-white" v-model="data.puller_color_reference" />
                                </td>
                                <td style="padding-top: 15px;" class="text-right">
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
                                        @input="
                                            zipperBookingConsumption(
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
                                    {{ parseFloat(data.total_booking_price).toFixed(4) }}
                                </td>
                                <td style="padding-top: 15px;" class="text-right">
                                    {{ parseFloat(data.price_variation).toFixed(4) }}
                                </td>
                                <!-- <td class="text-center" style="padding-top: 15px;"> {{ parseInt(Math.round(data.req_qty)) }} </td> -->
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
                        <td class="text-right tsticky-bottom">
                            <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Garment Quantity"> {{ parseInt(singleBom.garments_qty) }}</a>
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
                                {{ parseFloat( orderDeta.orderBom.total_booking_consumption ).toFixed(4) }}
                            </a>
                        </td>
                        <td class="text-right tsticky-bottom">
                            <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Booking Unit Price"> {{ parseFloat(orderDeta.orderBom.booking_unit_price).toFixed(4) }}</a>
                        </td>
                        <td class="text-right tsticky-bottom">
                            <a
                                class="font-weight-bold"
                                :class="
                                      parseFloat(orderDeta.orderBom.total_price) <
                                      parseFloat(orderDeta.orderBom.total_booking_price)
                                        ? 'text-danger'
                                        : 'text-dark'
                                    "
                                data-toggle="tooltip"
                                data-placement="top"
                                title=""
                                data-original-title="Total Booking Price"
                            >
                                {{ parseFloat(orderDeta.orderBom.total_booking_price).toFixed(4) }}
                            </a>
                        </td>
                        <td class="text-right tsticky-bottom">
                            <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Price Variation"> {{ parseFloat(orderDeta.orderBom.total_price_variation).toFixed( 4 ) }}</a>
                        </td>
                        <td class="text-center tsticky-bottom">
                            <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Booking Require Qty">
                                {{ parseInt( Math.round(orderDeta.orderBom.total_booking_require_qty) ) }}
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
                            :class="parseFloat(orderDeta.orderBom.total_booking_req_value) < parseFloat(orderDeta.orderBom.total_booking_value) ? 'text-danger' : ''"
                             data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Booking Value"> {{ parseFloat(orderDeta.orderBom.total_booking_value).toFixed(2) }}</a>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>
        <div class="row pt-5">
            <div class="col-xs-12 col-sm-4 pr0">
                <div class="form-group has-float-label mb-0">
                    <textarea v-model="singleBom.remarks" id="remarks" class="form-control" rows="1"></textarea>
                    <label for="remarks">Remarks</label>
                </div>
            </div>
            <div class="col-xs-12 col-sm-4 pr0">
                <div class="form-group has-float-label mb-0">
                    <textarea v-model="singleBom.description" id="description" class="form-control" rows="1"></textarea>
                    <label for="description">Description</label>
                </div>
            </div>
            <div class='col-sm-2 pr-0' v-if="fields.block_pi_id">
                <div class="form-group has-float-label mb-0">
                    <input type="number" step="any" class="form-control" :class="fields.block_remaining_value<0?'bg-danger':''" id="total-value"
                            placeholder="Total Value" v-model="fields.block_remaining_value" readonly>
                    <label for="total-value"> Block Remaining Value</label>
                </div>
            </div>
            <!-- <div class="col-xs-12 col-sm-2">
                <div class="form-group has-float-label has-required mb-0">
                    <input type="date" class="form-control" id="piDate" placeholder=" Shipment Date" v-model="singleBom.shipment_date" required />
                    <label for="piDate"> Shipment Date</label>
                </div>
            </div> -->
        </div>
        <div class="row">
            <div class="col-xs-12 col-sm-12 pr0">
                <div class="submit-invoice invoice-save-btn pull-right">
                    <button type="button" class="btn btn-outline-success" @click="submitForm()"><i class="fa fa-save"></i> Save</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: "ZipperComponentManualCreate",
        props: ["singleBom", "tapes", "fields", 'pi_categories','uom','ship_modes'],
        data() {
            return {
                brand: "",
                texModal: "",
                texCountArray: [0, 1],
                comsumptionFlag: false,
                priceFlag: false,
                qtyFlag: false,
                bookingValueFlag:false,
                attachments:"",
                block_pi:[],
                sales_contract:[],
                contract_id: null,
            };
        },
        created() {
            setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
            this.singleBom.shipment_date = this.fields.shipment_date;
            this.singleBom.description = this.fields.description;
            this.singleBom.remarks = this.fields.remarks;
            this.singleBom.pi_no = this.fields.pi_no;
            this.singleBom.ship_mode = this.fields.ship_mode;
            this.singleBom.pi_date = this.fields.pi_date;
            this.singleBom.pi_category = this.fields.pi_category;
            this.singleBom.hs_code = this.fields.hs_code;
            this.singleBom.total_pi_qty = this.fields.total_pi_qty;
            this.singleBom.total_pi_value = this.fields.total_pi_value;
            this.singleBom.pi_per_unit_price = this.fields.pi_per_unit_price;
            this.singleBom.zipper_uom = this.fields.zipper_uom;
            axios.get("/merch/get_block_pi/", {
                    params: {
                      buyer_id: this.fields.buyer_id
                    }   
                })
                .then((response) => {
                    if (response.data.type === "success") {
                        this.block_pi = Object.values(response.data.block_pi);
                        this.sales_contract = Object.values(response.data.sales_contract);
                        this.contract_id = this.singleBom.sales_contract_id;
                    } else {
                        this.block_pi = [];
                        this.sales_contract = [];
                    }
                });
        },
        methods: {
            select_block_pi() {
                if (this.fields.block_pi_id) {
                    const select_block_data = this.block_pi.find(({ id }) => id === this.fields.block_pi_id);
                    if(select_block_data){
                        let total_pi_value =0;
                        Object.entries(this.singleBom.orderDetails).forEach(([key, orderDeta]) => {
                            total_pi_value+= parseFloat(isNaN(orderDeta.orderBom.total_booking_value) ? 0 : orderDeta.orderBom.total_booking_value);
                        });
                        this.fields.block_remaining_value = parseFloat(select_block_data.block_remaining_value ?? 0) - parseFloat(total_pi_value);
                    }else{
                        this.fields.block_remaining_value = 0;
                    }
                }
            },
            fileChange(e){
                this.attachments = e.target.files[0];
            },
            submitForm() {
                let flag = 0;
                this.fields.contract_id = this.contract_id;
                // if (this.comsumptionFlag) {
                //     $.notify("The booking consumption can't exceed the unit consumption!", "error");
                //     flag = 1;
                // }
                // if (this.priceFlag) {
                //     $.notify("The booking price can't exceed the unit price!", "error");
                //     flag = 1;
                // }
                if (this.fields.block_pi_id && this.fields.block_remaining_value<0) {
                    $.notify("The Block Remaining Value can't less than Zero!", 'error');
                    flag = 1;
                }
                if (this.fields.contract_id ==null) {
                    $.notify("The Sales Contract is Required!", 'error');
                    flag = 1;
                }
                // if (this.qtyFlag || (parseInt(Math.round( this.singleBom.orderDetails[0].orderBom.total_booking_actual_qty)) > parseInt(Math.round(this.singleBom.precost_req_qty)))) {
                //     $.notify("The booking qty can't exceed the costing required qty!", "error");
                //     flag = 1;
                // }
                // if (this.bookingValueFlag || (parseFloat(this.singleBom.orderDetails[0].orderBom.total_booking_req_value ) < parseFloat( this.singleBom.orderDetails[0].orderBom.total_booking_value))) {
                //     $.notify("The total booking value can't exceed the total costing value!", "error");
                //     flag = 1;
                // }

                if (flag === 0) {
                    this.singleBom.zipper_uom = this.fields.zipper_uom;
                    this.$emit("submitForm", this.singleBom);
                }
            },
            zipperBookingConsumption(data, gQty, orderDeta, singleBom, d) {
                if (!data.size_length) {
                    $.notify("Please enter size measurement first!", "error");
                } else {
                    if (isNaN(data.unit_consumption) || parseFloat(data.unit_consumption) < 0) {
                        data.unit_consumption = order_consumption;
                        $.notify("Booking consumption must be numeric value and greater than 0!", "error");
                    }

                    data.booking_qty = parseInt(Math.round((data.unit_consumption > 0 ? parseFloat(data.unit_consumption) : 0) * gQty));
                    data.booking_max_qty = data.booking_qty;
                    let total_value = (data.booking_price > 0 ? parseFloat(data.booking_price) : 0) * (data.booking_qty > 0 ? parseFloat(data.booking_qty) : 0);
                    data.total_booking_price = (data.booking_price > 0 ? parseFloat(data.booking_price) : 0) * (data.unit_consumption > 0 ? parseFloat(data.unit_consumption) : 0);
                    data.price_variation = (orderDeta.orderBom.total_price > 0 ? parseFloat(orderDeta.orderBom.total_price) : 0) - (data.total_booking_price > 0 ? parseFloat(data.total_booking_price) : 0);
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
                    data.total_booking_price = (data.booking_price > 0 ? parseFloat(data.booking_price) : 0) * (data.unit_consumption > 0 ? parseFloat(data.unit_consumption) : 0);
                    data.price_variation = (orderDeta.orderBom.total_price > 0 ? parseFloat(orderDeta.orderBom.total_price) : 0) - (data.total_booking_price > 0 ? parseFloat(data.total_booking_price) : 0);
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
                let price = parseFloat(this.singleBom.standard_price) > 0 ? parseFloat(this.singleBom.standard_price) : 0;
                Object.values(this.singleBom.orderDetails[0].orderPo).forEach((po) => {
                    Object.values(po.poSize).forEach((size) => {
                        size.booking_price = parseFloat(price).toFixed(4);
                        console.log(`Size: ${size.size_length} = ${size.booking_price}`);
                        size.total_booking_price = (parseFloat(size.unit_consumption) > 0 ? parseFloat(size.unit_consumption) : 0) * (parseFloat(size.booking_price) > 0 ? parseFloat(size.booking_price) : 0);
                    });
                });
                this.calculateAllData();
            },
            setSizeWiseIncreasePrice() {
                if (parseFloat(this.singleBom.standard_price) > 0 && this.singleBom.standard_size) {
                    let increment_value = parseFloat(this.singleBom.increase_price) > 0 ? parseFloat(this.singleBom.increase_price).toFixed(4) : 0;
                    let price = parseFloat(this.singleBom.standard_price) > 0 ? parseFloat(this.singleBom.standard_price) : 0;
                    if (increment_value > 0) {
                        Object.values(this.singleBom.orderDetails[0].orderPo).forEach((po) => {
                            Object.values(po.poSize).forEach((size) => {
                                if (size.size_length) {
                                    if (parseFloat(size.unit_consumption) > 0) {
                                        if (parseFloat(size.size_length) !== parseFloat(this.singleBom.standard_size) && parseFloat(size.size_length) > parseFloat(this.singleBom.standard_size)) {
                                            let size_difference = (parseFloat(size.size_length) - parseFloat(this.singleBom.standard_size)).toFixed(4);
                                            size.booking_price = (parseFloat(price) + (parseFloat(size_difference) * parseFloat(increment_value))).toFixed(4);
                                            size.total_booking_price = (parseFloat(size.unit_consumption) > 0 ? parseFloat(size.unit_consumption) : 0) * (parseFloat(size.booking_price) > 0 ? parseFloat(size.booking_price) : 0);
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
            },
            setTeethColor() {
                if (this.singleBom.teeth_color) {
                    Object.values(this.singleBom.orderDetails[0].orderPo).forEach((po) => {
                        Object.values(po.poSize).forEach((size) => {
                            size.teeth_color = this.singleBom.teeth_color;
                        });
                    });
                }
            },
            setTeethColorReference() {
                if (this.singleBom.teeth_color_reference) {
                    Object.values(this.singleBom.orderDetails[0].orderPo).forEach((po) => {
                        Object.values(po.poSize).forEach((size) => {
                            size.teeth_color_reference = this.singleBom.teeth_color_reference;
                        });
                    });
                }
            },
            setPullerColor() {
                if (this.singleBom.puller_color) {
                    Object.values(this.singleBom.orderDetails[0].orderPo).forEach((po) => {
                        Object.values(po.poSize).forEach((size) => {
                            size.puller_color = this.singleBom.puller_color;
                        });
                    });
                }
            },
            setPullerColorReference() {
                if (this.singleBom.puller_color_reference) {
                    Object.values(this.singleBom.orderDetails[0].orderPo).forEach((po) => {
                        Object.values(po.poSize).forEach((size) => {
                            size.puller_color_reference = this.singleBom.puller_color_reference;
                        });
                    });
                }
            },


            calculateAllData()
            {
                const order_consumption = parseFloat(this.singleBom.consumption) + parseFloat(this.singleBom.extra_qty);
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
                        if(size.size_length && parseFloat(size.unit_consumption) > 0){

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
                            total_booking_qty += size.booking_qty ? parseInt(size.booking_qty) : 0;
                            total_booking_max_qty += size.booking_max_qty ? parseInt(size.booking_max_qty) : 0;
                        }
                    });

                });

                const total_bk_price = total_item > 0 ? total_booking_price / total_item : 0;
                const total_u_price = total_item > 0 ? total_unit_price / total_item : 0;
                const total_bk_consumption = total_consumption_item > 0 ? total_booking_consumption / total_consumption_item : 0;

                this.singleBom.orderDetails[0].orderBom.total_booking_price = parseFloat(total_bk_price).toFixed(4);
                this.singleBom.orderDetails[0].orderBom.booking_unit_price = total_booking_qty > 0 ? parseFloat((total_booking_value > 0 ? parseFloat(total_booking_value) : 0)/parseInt(Math.round(total_booking_qty))).toFixed(4) : 0;
                this.singleBom.orderDetails[0].orderBom.total_price_variation = (parseFloat(total_order_price) - parseFloat(total_bk_price)).toFixed(4);
                this.singleBom.orderDetails[0].orderBom.total_booking_require_qty = parseInt(Math.round(total_booking_max_qty));
                this.singleBom.orderDetails[0].orderBom.total_booking_qty = parseInt(Math.round(total_booking_qty));
                // this.singleBom.orderDetails[0].orderBom.total_booking_actual_qty = parseInt(Math.round(actual_qty));
                this.singleBom.orderDetails[0].orderBom.total_booking_value = parseFloat(total_booking_value).toFixed(2);
                this.singleBom.orderDetails[0].orderBom.total_booking_consumption = parseFloat(total_bk_consumption).toFixed(4);
                // this.singleBom.orderDetails[0].size_details = size_measurements;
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
                }else{
                    this.comsumptionFlag = false;
                }
                this.select_block_pi();
            }
        },
    };
</script>

<style scoped>
    .sticky-heading {
        position: sticky;
        top: 62px;
        z-index: 9999;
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
        z-index: 9999;
    }
    .z-index-2 {
        z-index: 2;
    }
    .z-index-3 {
        z-index: 3;
    }
</style>

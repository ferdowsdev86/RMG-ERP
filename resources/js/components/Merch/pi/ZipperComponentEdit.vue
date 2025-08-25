<template>
    <div class="col-md-12 px-0">
        <div class="row">
            <div class="col-xs-12 col-sm-2">
                <div class="form-group has-float-label has-required">
                    <input type="text" class="form-control" id="pi-no"
                           @keydown.space.prevent
                           placeholder="Enter PI Number..." v-model.trim="pidata.pi_no" required
                           autocomplete="off"/>
                    <label for="pi-no">PI No.</label>
                </div>
            </div>
            <div class="col-xs-12 col-sm-2">
                <div class="form-group has-float-label has-required">
                    <input type="date" class="form-control" id="piDate" placeholder="PI Date"
                           v-model="pidata.pi_date" required/>
                    <label for="piDate">PI Date</label>
                </div>
            </div>
            <div class="col-sm-2">
                <div class="form-group has-float-label has-required">
                    <v-select v-model="pidata.pi_category" :options="pi_categories"
                              placeholder="Choose PI Category..." id="pi-category"></v-select>
                    <label for="pi-category">PI Category </label>
                </div>
            </div>
            <div class="col-sm-2">
                <div class="form-group has-float-label has-required">
                    <v-select v-model="pidata.ship_mode" :options="ship_modes"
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
                           @change="fileChange"/>
                    <label for="pi-file">PI Upload</label>
                </div>
            </div>
            <div class="col-xs-12 col-sm-2">
                <div class="form-group has-float-label mb-0">
                    <input type="text" class="form-control" id="hs_code"
                           v-model="pidata.hs_code"/>
                    <label for="hs_code">HS Code</label>
                </div>
            </div>
<!--
            <div class='col-sm-2'>
                <div class="form-group has-float-label">
                    <input type="text" class="form-control" id="order-no" :value="pidata.unit_name"
                           placeholder="Order No" autocomplete="off" readonly>
                    <label for="order-no">Unit</label>
                </div>
            </div> -->
            <div class="col-xs-12 col-sm-2">
                <div class="form-group has-float-label has-required mb-0">
                    <v-select v-model="pidata.unit_id" :options="units"
                                label="hr_unit_short_name" :reduce="unit=>unit.hr_unit_id"
                                placeholder="Choose Unit..." id="unit">
                        <template slot="option.hr_unit_id" slot-scope="option">
                            <div style="display: flex; align-items: baseline">
                                <p>{{ option.hr_unit_short_name }}</p>
                            </div>
                        </template>
                    </v-select>
                    <label for="unit">Unit</label>
                </div>
            </div>
            <div class='col-sm-2'>
                <div class="form-group has-float-label">
                    <input type="text" class="form-control" id="order-no" :value="pidata.buyer" placeholder="Order No"
                           autocomplete="off" readonly>
                    <label for="order-no">Buyer</label>
                </div>
            </div>
            <!-- <div class='col-sm-2'>
                <div class="form-group has-float-label">
                    <input type="text" class="form-control" id="order-no" :value="pidata.sup_name"
                           placeholder="Order No" autocomplete="off" readonly>
                    <label for="order-no">Supplier</label>
                </div>
            </div> -->
            <div class="col-xs-12 col-sm-2">
                <div class="form-group has-float-label has-required mb-0">
                    <v-select v-model="pidata.mr_supplier_sup_id" :options="suppliers"
                                label="sup_name" :reduce="sup_name=>sup_name.sup_id"
                                placeholder="Choose Supplier..." id="supplier">
                        <template slot="option.sup_id" slot-scope="option">
                            <div style="display: flex; align-items: baseline">
                                <p>{{ option.sup_name }}</p>
                            </div>
                        </template>
                    </v-select>
                    <label for="supplier">PI Supplier</label>
                </div>
            </div>
            <div class="col-xs-12 col-sm-2">
                <div class="form-group has-float-label">
                    <input type="date" class="form-control" id="last_shipment_date" placeholder="Last Shipment Date"
                           v-model="pidata.last_shipment_date"/>
                    <label for="last_shipment_date">Last Shipment Date</label>
                </div>
            </div>
            <div class="col-xs-12 col-sm-2">
                <div  class="form-group has-float-label">
                    <v-select class="select-data" v-model="pidata.block_pi_id" :options="block_pi"
                        label="pi_no" :reduce="(pi) => pi.id" @input="select_block_pi"
                        placeholder="Choose Block PI..."></v-select>

                    <label for="block_pi"> Block PI </label>
                </div>
            </div>
            <div class="col-xs-12 col-sm-2">
                <div  class="form-group has-float-label has-required">
                    <v-select id="sales_contract" class="select-data" v-model="pidata.contract_id" :options="sales_contract"
                        label="lc_contract_no" :reduce="(contract) => contract.id" placeholder="Choose Sales Contract..."></v-select>

                    <label for="sales_contract"> Sales Contract </label>
                </div>
            </div>
            <div class="col-xs-12 col-sm-2">
                <div  class="form-group has-float-label has-required">
                    <v-select id="sales_contract" class="select-data" v-model="pidata.tt_foc_type" :options="tt_types"
                        label="name" :reduce="(type) => type.value" placeholder="Choose PI Type..."></v-select>

                    <label for="sales_contract">PI Type</label>
                </div>
            </div>
            <div class="col-xs-12 col-sm-2">
                <div  class="form-group has-float-label has-required">
                    <v-select id="sales_contract" class="select-data" v-model="pidata.tt_payment_type" :options="tt_payment_types"
                        label="name" :reduce="(type) => type.value" placeholder="Choose PI Payment Type..."></v-select>

                    <label for="sales_contract">PI Payment Type</label>
                </div>
            </div>
        </div>
        <hr>
        <div class="mb-5" v-for="(orderData,index) in pidata.piDetails">
            <div class="row">
                <div class='col-sm-2'>
                    <div class="form-group has-float-label">
                        <input type="text" class="form-control" id="order-no" :value="orderData.order_code"
                               placeholder="Order No" autocomplete="off" readonly>
                        <label for="order-no">Order No</label>
                    </div>
                </div>
                <div class='col-sm-2'>
                    <div class="form-group has-float-label">
                        <input type="text" class="form-control" id="item-name" :value="pidata.item_name"
                               placeholder="Item Name" readonly>
                        <label for="item-name">Item Name</label>
                    </div>
                </div>

                <div class='col-sm-2'>
                    <div class="form-group has-float-label">
                        <input type="text" class="form-control" id="article" :value="orderData.article_name"
                               placeholder="Article" readonly>
                        <label for="article">Article </label>
                    </div>
                </div>
                <div class='col-sm-2'>
                    <div class="form-group has-float-label">
                        <input type="text" class="form-control" id="uom" :value="orderData.uom_name" placeholder="UOM"
                               autocomplete="off" readonly>
                        <label for="uom">UOM</label>
                    </div>
                </div>
            </div>
            <div class='row fixed_making'>
                <table class="table table-bordered table-fixed table-head table-quick" id="itemList">
                    <thead>
                    <tr class="text-center active">
                        <th class="vertical-align">Tape Color</th>
                        <th class="vertical-align">Size</th>
                        <th class="vertical-align">Measurements</th>
                        <th class="vertical-align">Teeth<br>Color</th>
                        <th class="vertical-align" v-if="pidata.mr_buyer_b_id === '49'">Teeth<br>Color Reference</th>
                        <th class="vertical-align">Puller<br>Color</th>
                        <th class="vertical-align" v-if="pidata.mr_buyer_b_id === '49'">Puller<br>Color Reference</th>
                        <th class="vertical-align">Garment Qty</th>
                        <th class="vertical-align">PI <br>Consumption</th>
                        <th class="vertical-align">PI Unit Price</th>
                        <th class="vertical-align">Total Price</th>
                        <th class="vertical-align">Price Variation</th>
                        <th class="vertical-align">PI Qty</th>
                        <th class="vertical-align">PI Value</th>
                    </tr>

                    </thead>

                    <tbody class="xyz-body">
                    <tr :key="index+'_'+1">
                        <td :colspan="pidata.mr_buyer_b_id === '49' ? 8 : 6" class="sticky-heading"></td>
                        <td class="text-center sticky-heading">
                            <a class="font-weight-bold text-primary" data-toggle="tooltip" data-placement="top" title=""
                               data-original-title="Total Booking Unit Consumption">
                                {{ parseFloat(orderData.bk_consumption).toFixed(4) }}</a>
                        </td>
                        <td class="text-center sticky-heading">
                            <a class="font-weight-bold text-primary" data-toggle="tooltip" data-placement="top" title=""
                               data-original-title="Total Booking Unit Price">
                                {{ parseFloat(orderData.bk_unit_price).toFixed(4) }}</a>
                        </td>
                        <td class="text-center sticky-heading">
                            <a class="font-weight-bold text-primary" data-toggle="tooltip" data-placement="top" title=""
                               data-original-title="Total Booking Price">
                                {{ parseFloat(orderData.bk_consumption * orderData.bk_unit_price).toFixed(4) }}</a>
                        </td>
                        <td class="sticky-heading"></td>
                        <td class="sticky-heading text-center">
                            <a class="font-weight-bold text-primary" data-toggle="tooltip" data-placement="top" title=""
                               data-original-title="Total Booking Quantity">
                                {{ parseInt(Math.round(orderData.booking_qty)) }}</a>
                        </td>

                        <td class="text-center sticky-heading">
                            <a class="font-weight-bold text-primary" data-toggle="tooltip" data-placement="top" title=""
                               data-original-title="Total Booking Value"> {{
                                    parseFloat(orderData.bk_value).toFixed(2)
                                }}</a>
                        </td>
                    </tr>

                    <template v-for="(d,ck) in orderData.po_size_details">
                        <tr :key="ck" class="sticky-heading-2">
                            <td :colspan="pidata.mr_buyer_b_id === '49' ? 15 : 13"
                                style="vertical-align: top !important;">
                                <template v-if="d.po_no">
                                    <strong>PO No. :</strong>{{ d.po_no }} &nbsp;&nbsp;&nbsp;
                                </template>
                                <strong>Color:</strong>
                                <span
                                v-if="pidata.mr_buyer_b_id === '68'">{{ d.clr_name }} | {{ d.pc_nine }}</span> <span
                                v-else>{{ d.clr_name }}</span></td>
                        </tr>
                        <template v-for="(t, tk) in d.tape">
                            <template v-for="(data, k) in t.sizes">
                                <tr :key="ck+'-'+tk+'_'+k">

                                    <td v-if="k === 0" :rowspan="d.rowSpan"
                                        style="vertical-align: top !important;padding-top: 15px;">
                                        <input type="text" class="form-control cursor-pointer bg-white"
                                               v-model="data.tape_color" readonly>
                                    </td>
                                    <td class="text-center" style="padding-top: 15px;"> {{ data.size_name }}</td>
                                    <td class="text-center" style="padding-top: 15px;"> {{ data.size_length }}</td>
                                    <td style="padding-top: 15px;">
                                        <input type="text" class="form-control cursor-pointer bg-white"
                                               v-model="data.teeth_color" readonly>
                                    </td>
                                    <td style="padding-top: 15px;" v-if="pidata.mr_buyer_b_id === '49'">
                                        <input type="text" class="form-control cursor-pointer bg-white"
                                               v-model="data.teeth_color_reference" readonly>
                                    </td>
                                    <td style="padding-top: 15px;">
                                        <input type="text" class="form-control cursor-pointer bg-white"
                                               v-model="data.puller_color" readonly>
                                    </td>
                                    <td style="padding-top: 15px;" v-if="pidata.mr_buyer_b_id === '49'">
                                        <input type="text" class="form-control cursor-pointer bg-white"
                                               v-model="data.puller_color_reference" readonly>
                                    </td>
                                    <td class="text-center" style="padding-top: 15px;"> {{ parseInt(data.qty) }}</td>
                                    <td :class="data.pi_unit_consumption_status === true ? 'table-danger' : 'table-warning'"
                                        style="padding-top: 15px;">
                                        <input type="text" step="any"
                                               class="form-control cursor-pointer text-right bg-white"
                                               v-model="data.pi_unit_consumption"
                                               @input="zipperBookingConsumption(data,data.qty,orderData,d)">
                                    </td>
                                    <td style="padding-top: 15px;"
                                        :class="data.pi_price === true ? 'table-danger' : 'table-warning'">
                                        <input type="text" step="any"
                                               class="form-control cursor-pointer text-right bg-white"
                                               v-model="data.pi_price" @input="zipperBookingPrice(data,orderData,d)">
                                    </td>
                                    <td class="text-right" style="padding-top: 15px;">
                                        {{ parseFloat(data.total_pi_price).toFixed(4) }}
                                    </td>
                                    <td class="text-right" style="padding-top: 15px;">
                                        {{ parseFloat(data.pi_price_variation).toFixed(4) }}
                                    </td>
                                    <td style="padding-top: 15px;"
                                        :class="data.pi_qty === true ? 'table-danger' : 'table-warning'">
                                        <input type="number" step="any"
                                               class="form-control cursor-pointer text-center bg-white"
                                               v-model="data.pi_qty" @input="zipperBookingQty(data,orderData,d)">
                                    </td>
                                    <td class="text-right" style="padding-top: 15px;">
                                        {{ parseFloat(data.pi_value).toFixed(2) }}
                                    </td>
                                </tr>
                            </template>
                        </template>
                    </template>

                    <tr>
                        <td :colspan="pidata.mr_buyer_b_id === '49' ? 7 : 5" class="tsticky-bottom"><b>Total</b></td>
                        <td class="text-center tsticky-bottom">
                            <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title=""
                               data-original-title="Total Garment Quantity"> {{ parseInt(orderData.garments_qty) }}</a>
                        </td>
                        <td class="text-right tsticky-bottom">
                            <a class="font-weight-bold text-dark"
                               :class="parseFloat(orderData.bk_consumption) < parseFloat(orderData.pi_consumption) ? 'text-danger' : 'text-dark'"
                               data-toggle="tooltip" data-placement="top" title=""
                               data-original-title="Total PI Consumption">
                                {{ parseFloat(orderData.pi_consumption).toFixed(4) }}</a>
                        </td>
                        <td class="text-right tsticky-bottom">
                            <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title=""
                               data-original-title="Total PI Unit Price">
                                {{ parseFloat(orderData.pi_unit_price).toFixed(4) }}</a>
                        </td>
                        <td class="text-right tsticky-bottom">
                            <a class="font-weight-bold"
                               :class="parseFloat(orderData.total_booking_price) < parseFloat(orderData.total_pi_price) ? 'text-danger' : 'text-dark'"
                               data-toggle="tooltip" data-placement="top" title="" data-original-title="Total PI Price">
                                {{ parseFloat(orderData.total_pi_price).toFixed(4) }}</a>
                        </td>
                        <td class="text-right tsticky-bottom">
                            <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title=""
                               data-original-title="Total Price Variation">
                                {{ parseFloat(orderData.total_pi_price_variation).toFixed(4) }}</a>
                        </td>
                        <td class="text-center tsticky-bottom">
                            <a class="font-weight-bold" data-toggle="tooltip" data-placement="top" title=""
                               data-original-title="Total PI Qty"> {{
                                    parseInt(Math.round(orderData.total_pi_qty))
                                }}</a>
                        </td>
                        <td class="text-right tsticky-bottom">
                            <a class="font-weight-bold"
                               :class="parseFloat(orderData.bk_value) < parseFloat(orderData.pi_value) ? 'text-danger' : ''"
                               data-toggle="tooltip" data-placement="top" title="" data-original-title="Total PI Value">
                                {{ parseFloat(orderData.pi_value).toFixed(2) }}</a>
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
                    <textarea v-model="pidata.remarks" id="remarks" class="form-control" rows="1"></textarea>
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
                    <input type="number" class="form-control" id="totalPiQty" placeholder=" Total PI Qty"
                           :value="totalPiQty" readonly/>
                    <label for="totalPiQty"> Total PI Qty</label>
                </div>
            </div>
            <div class="col-xs-12 col-sm-2">
                <div class="form-group has-float-label has-required mb-0">
                    <input type="number" class="form-control"
                           id="finalTotalBookingValue"
                           placeholder=" Total Booking Value"
                           v-model="totalPiValue"/>
                    <label for="finalTotalBookingValue"> Total PI Value</label>
                </div>
            </div>
            <div class='col-sm-2 pr-0' v-if="pidata.block_pi_id">
                <div class="form-group has-float-label mb-0">
                    <input type="number" step="any" class="form-control" :class="pidata.block_remaining_value<0?'bg-danger':''" id="total-value"
                            placeholder="Total Value" v-model="pidata.block_remaining_value" readonly>
                    <label for="total-value"> Block Remaining Value</label>
                </div>
            </div>
            <div class="col-xs-12 col-sm-12 pr0">
                <div class="submit-invoice invoice-save-btn pull-right">
                    <button type="button" class="btn btn-outline-success" @click="submitForm()"><i
                        class="fa fa-save"></i> Update
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "ZipperComponentEdit",
    props: ['pidata', 'inputs', 'pi_categories', 'ship_modes','suppliers','units'],
    data() {
        return {
            url: window.location.origin,
            brand: '',
            texModal: '',
            texCountArray: [0, 1],
            comsumptionFlag: false,
            priceFlag: false,
            qtyFlag: false,
            bookingValueFlag: false,
            attachments: "",
            final_total_pi_value: null,
            totalPiQty: 0,
            block_pi:[],
            sales_contract:[],
            tt_types:[{name:'Regular',value:0},{name:'TT',value:1},{name:'RTGS',value:3}],
            tt_payment_types:[{name:'No',value:0},{name:'Yes',value:1}],
        }
    },
    created() {
        this.pidata.unit_id = parseInt(this.pidata.unit_id);
        this.pidata.tt_foc_type = parseInt(this.pidata.tt_foc_type);
        this.pidata.tt_payment_type = parseInt(this.pidata.tt_payment_type);
        setTimeout(() => {
            $('[data-toggle="tooltip"]').tooltip()
        }, 300);
        let total_pi_value = this.pidata.total_pi_value
        this.pidata.total_pi_value = total_pi_value;
        axios.get("/merch/get_block_pi/", {
                params: {
                  buyer_id: this.pidata.mr_buyer_b_id
                }
            })
            .then((response) => {
                if (response.data.type === "success") {
                    this.block_pi = Object.values(response.data.block_pi);
                    this.sales_contract = Object.values(response.data.sales_contract);
                    this.on_load_select_block_pi();
                } else {
                    this.block_pi = [];
                    this.sales_contract = [];
                }
                this.calculateAllData();
            });

    },
    methods: {
        on_load_select_block_pi() {
            if (this.pidata.block_pi_id) {

                this.block_pi.forEach((val) => {
                    if (val.id == this.pidata.block_pi_id) {
                        val.block_remaining_value = parseFloat(val.block_remaining_value ?? 0) + parseFloat(isNaN(this.totalPiValue) ? 0 : this.totalPiValue);
                        this.select_block_pi();
                    }
                });
            }
        },
        select_block_pi() {
            if (this.pidata.block_pi_id) {
                const select_block_data = this.block_pi.find(({ id }) => id === this.pidata.block_pi_id);
                if(select_block_data){
                    this.pidata.block_remaining_value = parseFloat(select_block_data.block_remaining_value ?? 0) - parseFloat(isNaN(this.totalPiValue) ? 0 : this.totalPiValue);
                }else{
                    this.pidata.block_remaining_value = 0;
                }
            }
        },
        fileChange(e) {
            this.attachments = e.target.files[0];
        },
        submitForm() {
            let flag = 0;
            if (!this.pidata.pi_no) {
                $.notify("The pi number is required!", 'error');
                flag = 1;
            } else this.pidata.pi_no = this.pidata.pi_no.replace(/\s/g, '')
            if (!this.pidata.pi_date) {
                $.notify("The pi date is required!", 'error');
                flag = 1;
            }
            if (!this.pidata.pi_category) {
                $.notify("The pi category is required!", 'error');
                flag = 1;
            }
            if (!this.pidata.ship_mode) {
                $.notify("The pi ship mode is required!", 'error');
                flag = 1;
            }
            if (this.comsumptionFlag) {
                $.notify("The pi consumption can't exceed the booking unit consumption!", 'error');
                flag = 1;
            }
            if (this.priceFlag) {
                $.notify("The pi price can't exceed the booking unit price!", 'error');
                flag = 1;
            }
            if (this.pidata.block_pi_id && this.pidata.block_remaining_value<0) {
                $.notify("The Block Remaining Value can't less than Zero!", 'error');
                flag = 1;
            }
            if (this.pidata.contract_id ==null) {
                $.notify("The Sales Contract is Required!", 'error');
                flag = 1;
            }
            if (this.pidata.tt_foc_type !== 0 && this.pidata.tt_foc_type !== 1 && this.pidata.tt_foc_type !== 3) {
                $.notify("The TT Type is Required!", 'error');
                flag = 1;
            }
            if (this.pidata.tt_payment_type !== 0 && this.pidata.tt_payment_type !== 1) {
                $.notify("The TT Payment Type is Required!", 'error');
                flag = 1;
            }
            // if (this.qtyFlag || (parseInt(Math.round(this.totalPiQty)) > parseInt(this.totalBookingQty))) {
            //     $.notify("The pi qty can't exceed the booking qty!", 'error');
            //     flag = 1;
            // }
            if (flag === 0 && parseInt(this.totalPiQty) > 0) {
                this.pidata.total_pi_value = this.final_total_pi_value
                this.pidata.total_pi_qty = this.totalPiQty
                let formData = new FormData();
                let files = this.attachments;
                formData.append("files", files);
                const config = {headers: {"Content-Type": "multipart/form-data"}};
                formData.append("inputs", JSON.stringify(this.pidata));
                $('.app-loader').show();
                axios.post(this.url + '/merch/pi-data-update', formData, config)
                    .then(response => {
                        $('.app-loader').hide();
                        if (response.data.type === 'success') {
                            $.notify('Data Has Been Updated Successfully', 'success');
                            window.location.href = this.url + '/merch/proforma_invoice';
                        } else {
                            $.each(response.data.message, function (index, val) {
                                $.notify(val, response.data.type);
                            });
                        }

                    })
                    .catch(error => {
                        $('.app-loader').hide();
                        $.notify("Something wrong, please try again!", 'error');
                        console.log(error)
                    })
                // this.$emit('submitForm',this.singleBom);
            }
        },
        zipperBookingConsumption(data, gQty, orderData, singleBom, d) {
            if (!data.size_length) {
                $.notify("Please enter size measurement first!", "error");
            } else {
                if (isNaN(data.pi_unit_consumption) || parseFloat(data.pi_unit_consumption) < 0) {
                    data.pi_unit_consumption = orderData.bk_consumption;
                    $.notify("Booking consumption must be numeric value and greater than 0!", "error");
                }

                data.pi_qty = parseInt(Math.round((data.pi_unit_consumption > 0 ? parseFloat(data.pi_unit_consumption) : 0) * gQty));
                let total_value = (data.pi_price > 0 ? parseFloat(data.pi_price) : 0) * (data.pi_qty > 0 ? parseFloat(data.pi_qty) : 0);
                data.total_pi_price = (data.pi_price > 0 ? parseFloat(data.pi_price) : 0) * (data.pi_unit_consumption > 0 ? parseFloat(data.pi_unit_consumption) : 0);
                data.pi_price_variation = (data.total_pi_price > 0 ? parseFloat(data.total_pi_price) : 0) - (data.pi_price > 0 ? parseFloat(data.pi_price) : 0);
                data.pi_value = parseFloat(total_value).toFixed(2);

                this.calculateAllData();

            }
        },
        zipperBookingPrice(data, orderData, singleBom, d) {
            if (!data.size_length) {
                $.notify("Please enter size measurement first!", "error");
            } else {
                const booking_price = parseFloat(orderData.bk_unit_price);
                if (isNaN(data.pi_price) || parseFloat(data.pi_price) < 0) {
                    data.pi_price = booking_price;
                    $.notify("Booking price must be numeric value and greater than 0!", "error");
                }

                data.total_pi_price = (data.pi_price > 0 ? parseFloat(data.pi_price) : 0) * (data.pi_unit_consumption > 0 ? parseFloat(data.pi_unit_consumption) : 0);
                data.pi_price_variation = (data.total_pi_price > 0 ? parseFloat(data.total_pi_price) : 0) - (data.pi_price > 0 ? parseFloat(data.pi_price) : 0);
                let total_value = (data.pi_price > 0 ? parseFloat(data.pi_price) : 0) * (data.pi_qty > 0 ? parseFloat(data.pi_qty) : 0);
                data.pi_value = parseFloat(total_value).toFixed(2);

                this.calculateAllData();
            }
        },
        zipperBookingQty(data, orderData, singleBom, d) {
            if (!data.size_length) {
                $.notify("Please enter size measurement first!", "error");
            } else {
                if (isNaN(data.pi_qty) || parseInt(data.pi_qty) < 0) {
                    data.pi_qty = parseInt(Math.round((data.pi_unit_consumption > 0 ? parseFloat(data.pi_unit_consumption) : 0) * (data.qty > 0 ? parseFloat(data.qty) : 0)));
                    $.notify("Booking qty must be numeric value and greater than 0!", "error");
                }
                let total_value = (data.pi_price > 0 ? parseFloat(data.pi_price) : 0) * (data.pi_qty > 0 ? parseInt(data.pi_qty) : 0);
                data.pi_value = parseFloat(total_value).toFixed(2);
                this.calculateAllData();
            }
        },

        calculateAllData() {
            this.totalPiQty = 0
            this.pidata.piDetails.map((piDetail) => {
                const total_booking_consumption = parseFloat(piDetail.bk_consumption);
                let total_pi_consumption = 0;
                let total_pi_price = 0;
                let total_unit_price = 0;
                let total_booking_price = piDetail.bk_price;
                let total_item = 0;
                let total_consumption_item = 0;
                let total_pi_qty = 0;
                let total_garment_qty = 0;
                let total_pi_value = 0;
                Object.values(piDetail.po_size_details).forEach((po) => {
                    Object.values(po.tape).forEach((tape) => {
                        Object.values(tape.sizes).forEach((size) => {
                            if (parseInt(size.qty) > 0) {
                                total_garment_qty += parseInt(size.qty);
                            }
                            if (size.size_length && parseFloat(size.pi_unit_consumption) > 0) {

                                total_pi_consumption += parseFloat(size.pi_unit_consumption);
                                total_consumption_item++;
                                if (parseFloat(size.pi_price) > 0) {
                                    total_pi_price += parseFloat(size.pi_unit_consumption) * parseFloat(size.pi_price);
                                    total_unit_price += parseFloat(size.pi_price);
                                    total_pi_value += parseFloat(size.pi_value);
                                    total_item++;
                                } else {
                                    total_pi_price += 0;
                                }
                                total_pi_qty += size.pi_qty ? parseInt(size.pi_qty) : 0;
                                size.pi_price_variation = (size.total_pi_price ? parseFloat(size.total_pi_price) : 0) - (size.pi_price ? parseFloat(size.pi_price) : 0);
                            }
                        });
                    });

                });

                const total_piprice = total_item > 0 ? total_pi_price / total_item : 0;

                const total_u_price = total_item > 0 ? total_unit_price / total_item : 0;
                const total_piconsumption = total_consumption_item > 0 ? total_pi_consumption / total_consumption_item : 0;

                piDetail.garments_qty = parseInt(total_garment_qty);
                piDetail.total_pi_price = parseFloat(total_piprice).toFixed(4);
                piDetail.pi_unit_price = total_pi_qty > 0 ? parseFloat((total_pi_value > 0 ? parseFloat(total_pi_value) : 0) / parseInt(Math.round(total_pi_qty))).toFixed(4) : 0;
                piDetail.total_pi_price_variation = (parseFloat(total_piprice) - parseFloat(piDetail.pi_unit_price)).toFixed(4);

                piDetail.total_pi_qty = parseInt(Math.round(total_pi_qty));
                piDetail.pi_value = parseFloat(total_pi_value).toFixed(2);
                piDetail.pi_consumption = parseFloat(total_piconsumption).toFixed(4);
                this.totalPiQty += piDetail.total_pi_qty;
                if (parseFloat(total_booking_price).toFixed(4) < parseFloat(total_piprice).toFixed(4)) {
                    console.log(`${parseFloat(total_booking_price).toFixed(4)} < ${parseFloat(total_piprice).toFixed(4)}`);
                    this.priceFlag = true;
                    // $.notify("Total booking price must be less than or equal to total order price!", "error");
                } else {
                    this.priceFlag = false;
                }
                //  if(parseFloat(this.singleBom.orderDatails[0].orderBom.total_booking_req_value ) < parseFloat( this.singleBom.orderDatails[0].orderBom.total_booking_value))
                // {
                //     this.bookingValue = true;
                // }else{
                //     this.bookingValue = false;
                // }
                // console.log('bk_value = '+this.bookingValue);
                if (parseFloat(total_piconsumption).toFixed(4) > parseFloat(total_booking_consumption).toFixed(4)) {
                    this.comsumptionFlag = true;
                    // $.notify("Total booking consumption must be less than or equal to total unit consumption!", "error");
                } else {
                    this.comsumptionFlag = false;
                }
            })
            this.pidata.total_pi_value = 0;
            this.select_block_pi();
        }
    },
    computed: {
        totalGarmentQty() {
            return parseInt(this.pidata.piDetails.reduce((total, {garments_qty}) => total + garments_qty, 0))
        },
        totalBookingQty() {
            return parseInt(this.pidata.piDetails.reduce((total, {booking_qty}) => total + parseInt(booking_qty), 0))
        },
        totalPiValue: {
            get() {
                return this.final_total_pi_value = this.pidata.total_pi_value > 0 ? parseFloat(this.pidata.total_pi_value) : parseFloat(this.pidata.piDetails.reduce((total, piDetail) => parseFloat(total) + parseFloat(piDetail.pi_value), 0.00)).toFixed(2);
            },
            set(newValue) {
                const new_value = parseFloat(newValue);
                const totalPiValue = parseFloat(this.totalPiValue);
                this.select_block_pi();
                if ((new_value <= (totalPiValue + 1.00)) && (new_value >= (Math.abs(totalPiValue - 1.00)))) {
                    return this.final_total_pi_value = newValue;
                } else {
                    $.notify("The booking value can't difference <> 1", 'error');
                    return this.final_total_pi_value = this.totalPiValue;
                }
            }
        }
    },
}
</script>

<style scoped>
.fixed_making {
    height: calc(45vh);
    overflow: auto;
}

.sticky-heading {
    position: sticky;
    top: 62px;
    z-index: 999;
    background: #fff;
}

.sticky-heading-2 {
    position: sticky;
    top: 92px;
    z-index: 999;
    background: #ceebee;
}

.tsticky-bottom {
    background: white;
    position: sticky;
    bottom: 0;
    box-shadow: 0 1px 2px 1px rgb(0 0 0 / 40%);
    color: #000;
    z-index: 999;
}
</style>

<template>
    <div class="col-md-12">
        <div class="row">
            <div class="col-xs-12 col-sm-2">
                <div class="form-group has-float-label has-required">
                    <input type="text" class="form-control" id="pi-no"
                           @keydown.space.prevent
                           placeholder="Enter PI Number..." v-model.trim="inputs.pi_no" required
                           autocomplete="off"/>
                    <label for="pi-no">PI No.</label>
                </div>
            </div>
            <div class="col-xs-12 col-sm-2">
                <div class="form-group has-float-label has-required">
                    <input type="date" class="form-control" id="piDate" placeholder="PI Date"
                           v-model="inputs.pi_date" required/>
                    <label for="piDate">PI Date</label>
                </div>
            </div>
            <div class="col-sm-2">
                <div class="form-group has-float-label has-required">
                    <v-select v-model="inputs.pi_category" :options="pi_categories"
                              placeholder="Choose PI Category..." id="pi-category"></v-select>
                    <label for="pi-category">PI Category </label>
                </div>
            </div>
            <div class="col-sm-2">
                <div class="form-group has-float-label has-required">
                    <v-select v-model="inputs.ship_mode" :options="ship_modes"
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
                           v-model="inputs.hs_code"/>
                    <label for="hs_code">HS Code</label>
                </div>
            </div>

            <div class='col-sm-2'>
                <div class="form-group has-float-label">
                    <input type="text" class="form-control" id="order-no" :value="booking_master.unit_name"
                           placeholder="Order No" autocomplete="off" readonly>
                    <label for="order-no">Unit</label>
                </div>
            </div>
            <div class='col-sm-2'>
                <div class="form-group has-float-label">
                    <input type="text" class="form-control" id="order-no" :value="booking_master.buyer"
                           placeholder="Order No" autocomplete="off" readonly>
                    <label for="order-no">Buyer</label>
                </div>
            </div>
            <div class='col-sm-2'>
                <div class="form-group has-float-label">
                    <input type="text" class="form-control" id="order-no" :value="booking_master.supplier"
                           placeholder="Order No" autocomplete="off" readonly>
                    <label for="order-no">Supplier</label>
                </div>
            </div>
            <div class="col-sm-2">
                <div  class="form-group has-float-label">
                    <v-select class="select-data" v-model="inputs.block_pi_id" :options="block_pi"
                        label="pi_no" :reduce="(pi) => pi.id" @input="select_block_pi"
                        placeholder="Choose Block PI..."></v-select>

                    <label for="block_pi"> Block PI </label>
                </div>
            </div>
            <div class="col-xs-12 col-sm-2">
                <div  class="form-group has-float-label has-required">
                    <v-select id="sales_contract" class="select-data" v-model="contract_id" :options="sales_contract"
                        label="lc_contract_no" :reduce="(contract) => contract.id" placeholder="Choose Sales Contract..."></v-select>

                    <label for="sales_contract"> Sales Contract </label>
                </div>
            </div>
            <div class="col-xs-12 col-sm-2">
                <div  class="form-group has-float-label has-required">
                    <v-select id="sales_contract" class="select-data" v-model="inputs.tt_foc_type" :options="tt_types"
                        label="name" :reduce="(type) => type.value" placeholder="Choose PI Type..."></v-select>

                    <label for="sales_contract">PI Type</label>
                </div>
            </div>
            <div class="col-xs-12 col-sm-2">
                <div  class="form-group has-float-label has-required">
                    <v-select id="sales_contract" class="select-data" v-model="inputs.tt_payment_type" :options="tt_payment_types"
                        label="name" :reduce="(type) => type.value" placeholder="Choose PI Payment Type..."></v-select>

                    <label for="sales_contract">PI Payment Type</label>
                </div>
            </div>
        </div>
        <hr>
        <div class="mb-5" v-for="(singleBom,bomIndex) in singleBoms">
            <div class="row">
                <div class='col-sm-2'>
                    <div class="form-group has-float-label">
                        <input type="text" class="form-control" id="order-no" :value="singleBom.order_code"
                               placeholder="Order No" autocomplete="off" readonly>
                        <label for="order-no">Order No</label>
                    </div>
                </div>
                <div class='col-sm-2'>
                    <div class="form-group has-float-label">
                        <input type="text" class="form-control" id="item-name" :value="singleBom.item_name"
                               placeholder="Item Name" readonly>
                        <label for="item-name">Item Name</label>
                    </div>
                </div>

                <div class='col-sm-2'>
                    <div class="form-group has-float-label">
                        <input type="text" class="form-control" id="article" :value="singleBom.article_name"
                               placeholder="Article" readonly>
                        <label for="article">Article </label>
                    </div>
                </div>
                <div class='col-sm-2'>
                    <div class="form-group has-float-label">
                        <input type="text" class="form-control" id="uom" :value="singleBom.uom" placeholder="UOM"
                               autocomplete="off" readonly>
                        <label for="uom">UOM</label>
                    </div>
                </div>
            </div>
            <div class='row fixed_making'>
                <div class="col-md-12 table-responsive">
                    <table class="table table-bordered table-fixed table-head table-quick" id="itemList">

                        <tbody class="xyz-body" v-for="(orderDeta, k) in singleBom.orderDetails" style="position:relative;">
                        <tr class="active">
                            <td class="sticky-heading" style="width:200px;">
                                <!-- <v-select v-model="brand" :options="thread_brands" label="name" :reduce="(brand) => brand.id"  @input="setTexBrand(orderDeta)" placeholder="Choose Brand..." id="item-thread-brand" style="width:200px;background:white;">

                                </v-select> -->
                            </td>
                            <td class="text-center">
                                <!-- <a class="font-weight-bold text-primary" data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Garments Quantity" > {{ parseFloat(singleBom.garments_qty).toFixed(4) }}</a> -->
                            </td>
                            <td></td>
                            <td></td>
                            <td class="text-center sticky-heading"
                                :colspan="singleBom.orderDetails[0].orderPo[0].totalTexCount">
                                <a class="font-weight-bold text-primary" data-toggle="tooltip" data-placement="top" title=""
                                data-original-title="Total Booking Cone Qty">
                                    {{ parseInt(orderDeta.orderBom.total_booking_qty) }}</a>
                            </td>
                            <td class="text-center sticky-heading">
                                <a class="font-weight-bold text-primary" data-toggle="tooltip" data-placement="top" title=""
                                data-original-title="Total Booking Value">
                                    {{ parseFloat(orderDeta.orderBom.total_booking_value).toFixed(2) }}</a>
                            </td>

                        </tr>
                        <tr class="bg-primary">
                            <td class="text-center font-weight-bold sticky-heading">Color</td>
                            <td class="text-center font-weight-bold sticky-heading" style="width:110px;">Garment Qty</td>
                            <td class="text-center font-weight-bold sticky-heading">Shade</td>
                            <td class="text-center font-weight-bold sticky-heading" style="width:150px;">Remarks</td>
                            <td class="text-center font-weight-bold sticky-heading"
                                :colspan="singleBom.orderDetails[0].orderPo[0].totalTexCount">Tex
                            </td>
                            <td class="text-center font-weight-bold sticky-heading">Total Value</td>
                        </tr>

                        <template v-for="(d, dIndx) in orderDeta.orderPo">
                            <template v-if="d.checked">
                                <template v-for="(s, sIndx) in d.shades">
                                    <tr v-for="(m, mIndx) in texCountArray" :key="dIndx+'_'+sIndx+'_'+mIndx">
                                        <td v-if="sIndx == 0 && mIndx == 0" :rowspan="d.shades.length * 2">
                                            <p v-if="d.color_name">
                                            <span v-if="booking_master.mr_buyer_b_id === '68'">{{
                                                    d.color_name
                                                }} | {{ d.remarks }} | {{ d.additional_color }}</span>
                                                <span v-else>{{ d.color_name }}</span>
                                            </p>
                                            <p v-else>
                                                <!-- <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Remove" @click="removeRow(dIndx)">
                                                    <i class="fa fa-minus-square text-danger"  style="float:left;font-size:20px;"></i>
                                                </a> -->
                                            </p>
                                        </td>
                                        <td v-if="sIndx == 0 && mIndx == 0" :rowspan="d.shades.length * 2"
                                            class="text-center">
                                            <input type="text" v-model="d.qty" disabled
                                                class="form-control text-center bg-white" :id="`garment_qty_${dIndx}`"
                                                style="width:100px;" @input="threadGarmentQty(d,orderDeta)">
                                        </td>
                                        <td v-if="mIndx == 0" :rowspan="texCountArray.length"
                                            style="position:relative;padding-left:25px;width:200px;">
                                            <!-- <a v-if="parseInt(sIndx) === 0" data-toggle="tooltip" data-placement="top" title="" data-original-title="Add More Shade" @click="addMoreShade(d)">
                                                <i class="fa fa-plus-circle text-success add-more-icon"></i>
                                            </a>
                                            <a v-if="parseInt(sIndx) !== 0" data-toggle="tooltip" data-placement="top" title="" data-original-title="Remove" @click="removeShade(d,sIndx)">
                                                <i class="fa fa-minus-circle text-danger add-more-icon"></i>
                                            </a> -->
                                            <v-select v-model="s.shade_id" disabled :options="shades"
                                                    @input="getShadeTexPreviousConsumption(d,s)" label="shade_name"
                                                    :reduce="shade => shade.id" placeholder="Choose Shade..."
                                                    :id="`item-thread-shade-${k}`" style="width:180px;background:white;">

                                            </v-select>
                                        </td>
                                        <td v-if="mIndx == 0" :rowspan="texCountArray.length">
                                            <input type="text" v-model="s.remarks" class="form-control text-left bg-white"
                                                :id="`remarks_${k}`" style="width:150px;" disabled>
                                        </td>
                                        <template v-if="mIndx == 0">
                                            <template v-for="(t, tIndx) in s.tex">
                                                <td :key="tIndx+'_'+mIndx+'_'+sIndx+'_'+dIndx" class="text-center tex-head">
                                                    <a data-toggle="tooltip" data-placement="top" title=""
                                                    :data-original-title="`Brand: ${t.brand ? t.brand : ''}, Length: ${t.length}, Consumption: ${t.pi_unit_consumption ? t.pi_unit_consumption : 0}, Price: ${t.pi_price}, Total Value: ${t.pi_value ? t.pi_value : 0}`">{{
                                                            t.tex_name
                                                        }}</a>
                                                </td>
                                            </template>
                                        </template>
                                        <template v-if="mIndx == 1">

                                            <td v-for="(t, tIndx) in s.tex"
                                                :style="t.req_qty ? {background:'#fff',cursor:'pointer'} : {background:'#ffa9a9',cursor:'not-allowed'}"
                                                :key="tIndx+'_'+mIndx+'_'+sIndx+'_'+dIndx"
                                                :id="`style-${bomIndex}-${k}-${dIndx}-${sIndx}-${tIndx}`"
                                                class="tax-input text-center tooltip-wrapper" style="position:relative;">
                                                <!-- <button type="button" hidden=""
                                                        :id="`modal-btn-${bomIndex}-${k}-${dIndx}-${sIndx}-${tIndx}`"
                                                        class="btn btn-primary" data-toggle="modal"
                                                        :data-target="`#tax-modal-${bomIndex}-${k}-${dIndx}-${sIndx}-${tIndx}`">
                                                </button> -->
                                                <div class="modal fade"
                                                    :id="`tax-modal-${bomIndex}-${k}-${dIndx}-${sIndx}-${tIndx}`"
                                                    data-backdrop="static" data-keyboard="false" tabindex="-1"
                                                    aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                                    <div class="modal-dialog" style="min-width: 65%">
                                                        <div class="modal-content">
                                                            <button hidden="" type="button" class="modal-close"
                                                                    data-dismiss="modal" aria-label="Close">x
                                                            </button>
                                                            <div class="col-md-12 tex-modal">
                                                                <div class="row p-2">
                                                                    <div class="col-md-12 text-center p-2 mb-3"
                                                                        style="border-bottom:1px solid #eee;">
                                                                        <b>Tex: {{ t.tex_name }}</b>
                                                                    </div>
                                                                    <div class="col-md-12 font-weight-bold alert alert-danger" role="alert" v-if="alert_msg" style="border-radius: 5px !important;">
                                                                        <i class="fa fa-exclamation-circle fa-2x mr-2" aria-hidden="true"></i> {{ alert_msg }}
                                                                    </div>
                                                                    <div class="col-md-12 px-0">
                                                                        <table class="table table-bordered">
                                                                            <tbody>
                                                                            <tr class="bg-primary">
                                                                                <td class="text-center"
                                                                                    style="width:200px;">Brand
                                                                                </td>
                                                                                <td class="text-center">Length</td>
                                                                                <td class="text-center"
                                                                                    style="width:170px;">Consumption (Meter)
                                                                                </td>
                                                                                <td class="text-center">Unit Price</td>
                                                                                <td class="text-center"
                                                                                    style="width:115px;">Cone Quantity
                                                                                </td>
                                                                                <td class="text-center"
                                                                                    style="width:100px;">Total Value
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="text-center"
                                                                                    :class="t.brand ? 'table-warning' : 'table-danger'">
                                                                                    <v-select disabled v-model="t.brand"
                                                                                            :options="thread_brands"
                                                                                            label="name"
                                                                                            :reduce="(brand) => brand.id"
                                                                                            placeholder="Choose Brand..."
                                                                                            id="item-thread-brand"
                                                                                            class="bg-white">

                                                                                    </v-select>
                                                                                </td>
                                                                                <td class="text-center">{{ t.length }}</td>
                                                                                <td class="text-center"
                                                                                    :class="t.pi_unit_consumption ? 'table-warning' : 'table-danger'">
                                                                                    <input type="text"
                                                                                        :id="`unit_consumption-${sIndx+tIndx}`"
                                                                                        v-model="t.pi_unit_consumption"
                                                                                        @input="unitConsumption(singleBom,t,d.qty)"
                                                                                        class="form-control text-right bg-white">
                                                                                </td>
                                                                                <td class="text-right"
                                                                                    :class="t.pi_price ? 'table-warning' : 'table-danger'">
                                                                                    <input type="text"
                                                                                        :id="`price-${sIndx+tIndx}`"
                                                                                        v-model="t.pi_price"
                                                                                        @input="conePrice(singleBom,t,d.qty)"
                                                                                        class="form-control text-right bg-white">
                                                                                </td>
                                                                                <td class="text-right"
                                                                                    :class="t.pi_qty ? 'table-warning' : 'table-danger'">
                                                                                    <input type="text"
                                                                                        :id="`req_qty-${sIndx+tIndx}`"
                                                                                        v-model="t.pi_qty"
                                                                                        @input="coneConsumption(singleBom,t,d.qty)"
                                                                                        class="form-control text-right bg-white">
                                                                                </td>
                                                                                <td class="text-right">{{ t.pi_value }}</td>
                                                                            </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="form-group text-right">
                                                                            <button type="button"
                                                                                    class="btn btn-sm btn-danger mr-3"
                                                                                    @click="closeTexModal(t,s,orderDeta)">
                                                                                Close
                                                                            </button>
                                                                            <button type="button"
                                                                                    class="btn btn-sm btn-success"
                                                                                    @click="confirmTexData(singleBom,t,s,d,orderDeta)">
                                                                                Confirm
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <a class="d-block"
                                                @click="t.req_qty ? showTexModal(s,t,bomIndex,k,dIndx,sIndx,tIndx) : null"
                                                :style="t.req_qty ? {cursor:'pointer'} : {cursor:'not-allowed'}">{{
                                                        t.pi_qty
                                                    }}</a>
                                            </td>
                                        </template>
                                        <!-- <td v-if="mIndx == 0" :rowspan="texCountArray.length" class="text-right">
                                            {{ parseFloat(s.total_price).toFixed(4) }}
                                        </td> -->
                                        <td v-if="mIndx == 0" :rowspan="texCountArray.length" class="text-right">
                                            {{ parseFloat(s.total_pi_value).toFixed(2) }}
                                        </td>
                                    </tr>

                                </template>
                            </template>
                        </template>
                        <tr class="text-center active">
                            <td>
                                <b style="float:right;">Total</b>
                            </td>

                            <td class="text-center">
                                <a class="font-weight-bold"
                                :class="parseFloat(singleBom.total_garments_qty) > parseFloat(singleBom.garments_qty) ? 'text-danger' : 'text-dark'"
                                data-toggle="tooltip" data-placement="top" title=""
                                data-original-title="PI Garments Quantity"> {{
                                        parseInt(singleBom.total_garments_qty)
                                    }}</a>
                            </td>
                            <td></td>
                            <td></td>
                            <td class="text-center" :colspan="singleBom.orderDetails[0].orderPo[0].totalTexCount">
                                <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title=""
                                data-original-title="Total PI Cone Quantity"> {{
                                        parseInt(orderDeta.orderBom.total_pi_qty)
                                    }}</a>
                            </td>
                            <td class="text-right">
                                <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title=""
                                data-original-title="Total PI Value">
                                    {{ parseFloat(orderDeta.orderBom.total_pi_value).toFixed(2) }}</a>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- <div class='col-sm-2'>
            <div class="form-group has-float-label">
                <input type="text" class="form-control text-right" id="uom" :value="parseFloat(singleBom.precost_unit_price).toFixed(4)" placeholder="UOM" autocomplete="off" readonly>
                <label for="uom">Unit Price</label>
            </div>
        </div> -->


        <div class="row pt-5">
            <div class="col-xs-12 col-sm-2 pr0">
                <div class="form-group has-float-label mb-0">
                    <textarea v-model="inputs.remarks" id="remarks" class="form-control" rows="1"></textarea>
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
                    <input type="number" class="form-control" id="totalPiQty" placeholder=" Total Booking Qty"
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
            <div class='col-sm-2 pr-0' v-if="inputs.block_pi_id">
                <div class="form-group has-float-label mb-0">
                    <input type="number" step="any" class="form-control" :class="inputs.block_remaining_value<0?'bg-danger':''" id="total-value"
                            placeholder="Total Value" v-model="inputs.block_remaining_value" readonly>
                    <label for="total-value"> Block Remaining Value</label>
                </div>
            </div>
            <div class="col-sm-2">
                <div class="form-group has-float-label has-required mb-0">
                    <v-select v-model="inputs.notify_unit_id" :options="$parent.attributes.unit" label="hr_unit_short_name" :reduce="hr_unit_short_name=>hr_unit_short_name.hr_unit_id" placeholder="Choose Unit..." id="unit">
                        <template slot="option.hr_unit_id" slot-scope="option">
                            <div style="display: flex; align-items: baseline">
                            <p>{{ option.hr_unit_short_name }}</p>
                            </div>
                        </template>
                    </v-select>
                    <label for="unit">Notify Unit </label>
                </div>
            </div>

            <div class="col-xs-12 col-sm-2 pr0">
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
    name: "ThreadComponent",
    props: ['singleBoms', 'shades', 'thread_brands', 'inputs', 'pi_categories', 'booking_master', 'ship_modes','units'],
    data() {
        return {
            url: window.location.origin,
            brand: '',
            texModal: '',
            texCountArray: [0, 1],
            priceFlag: false,
            qtyFlag: false,
            garments_qty: 0,
            po: {},
            attachments: "",
            totalGarmentQty: 0,
            final_total_pi_value: null,
            oldTaxValue: {},
            block_pi:[],
            sales_contract:[],
            contract_id: null,
            tt_types:[{name:'Regular',value:0},{name:'TT',value:1},{name:'RTGS',value:3}],
            tt_payment_types:[{name:'No',value:0},{name:'Yes',value:1}],
            gstar_range:[
                {min:1,max:500,pct:0.35},
                {min:501,max:1000,pct:0.25},
                {min:1001,max:2000,pct:0.22},
                {min:2001,max:3000,pct:0.20},
                {min:3001,max:5000,pct:0.18},
                {min:5001,max:null,pct:0.18},
            ],
            alert_msg:null,
            alert_flag:false
        }
    },
    created() {
        setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
        this.inputs.notify_unit_id = this.booking_master.notify_unit_id ? parseInt(this.booking_master.notify_unit_id) : null;
        // this.totalGarmentsQty();
        this.onLoadTotalCalculation();
        // this.inputs.tt_foc_type = 0;
        // this.inputs.tt_payment_type = 0;
        axios.get("/merch/get_block_pi/", {
                params: {
                  buyer_id: this.booking_master.mr_buyer_b_id,
                  booking_id: this.booking_master.mr_booking_id
                }
            })
            .then((response) => {
                if (response.data.type === "success") {
                    this.block_pi = Object.values(response.data.block_pi);
                    this.sales_contract = Object.values(response.data.sales_contract);
                    this.contract_id = this.booking_master.contract_id;
                } else {
                    this.block_pi = [];
                    this.sales_contract = [];
                }
            });
    },
    mounted() {
        this.inputs.notify_unit_id = this.booking_master.notify_unit_id ? parseInt(this.booking_master.notify_unit_id) : null;
    },
    methods: {
        select_block_pi() {
            if (this.inputs.block_pi_id) {
                const select_block_data = this.block_pi.find(({ id }) => id === this.inputs.block_pi_id);
                if(select_block_data){
                    this.inputs.block_remaining_value = parseFloat(select_block_data.block_remaining_value ?? 0) - parseFloat(isNaN(this.totalPiValue) ? 0 : this.totalPiValue);
                }else{
                    this.inputs.block_remaining_value = 0;
                }
            }
        },
        fileChange(e) {
            this.attachments = e.target.files[0];
        },
        submitForm() {
            let flag = 0;
            this.inputs.contract_id = this.contract_id;
            if (this.inputs.block_pi_id && this.inputs.block_remaining_value<0) {
                $.notify("The Block Remaining Value can't less than Zero!", 'error');
                flag = 1;
            }
            if (!this.inputs.pi_no) {
                $.notify("The pi number is required!", 'error');
                flag = 1;
            } else this.inputs.pi_no = this.inputs.pi_no.replace(/\s/g, '')
            if (!this.inputs.pi_date) {
                $.notify("The pi date is required!", 'error');
                flag = 1;
            }
            if (!this.inputs.pi_category) {
                $.notify("The pi category is required!", 'error');
                flag = 1;
            }
            if (!this.inputs.ship_mode) {
                $.notify("The pi ship mode is required!", 'error');
                flag = 1;
            }
            if (this.inputs.contract_id ==null) {
                $.notify("The Sales Contract is Required!", 'error');
                flag = 1;
            }
            if (this.inputs.tt_foc_type !== 0 && this.inputs.tt_foc_type !== 1 && this.inputs.tt_foc_type !== 3) {
                $.notify("The PI Type is Required!", 'error');
                flag = 1;
            }
            if (this.inputs.tt_payment_type !== 0 && this.inputs.tt_payment_type !== 1) {
                $.notify("The PI Payment Type is Required!", 'error');
                flag = 1;
            }
            // this.singleBoms.forEach(singleBom => {
            //         singleBom.orderDetails.forEach(orderDetail => {
            //             orderDetail.orderPo.forEach(po => {
            //                 Object.values(po.shades).forEach(shade => {

            //                     Object.values(shade.tex).forEach(t => {
            //                         if(parseFloat(t.price) > 0 && parseFloat(t.req_qty) > 0)
            //                         {
            //                             let price = 0;
            //                             this.alert_flag = false;
            //                             this.alert_msg = null;
            //                             if(singleBom.uom === 'Cone')
            //                             {
            //                                 price = t.pi_price;
            //                                 if(parseFloat(price) > parseFloat(singleBom.precost_unit_price))
            //                                 {
            //                                     this.alert_flag = this.calculateGapPercentage(parseFloat(price), parseFloat(singleBom.precost_unit_price)) > 15  ? true : false;
            //                                     this.alert_msg = this.alert_flag ? `Costing UOM is ${singleBom.uom}, unit price ${singleBom.precost_unit_price} and ${t.tex_name} current unit price ${parseFloat(price)} has a difference` : null;
            //                                 }
            //                             }else if(singleBom.uom === 'Meter')
            //                             {
            //                                 price = parseFloat(t.pi_price)/parseInt(t.length);
            //                                 this.alert_flag = this.calculateGapPercentage(parseFloat(price),parseFloat(singleBom.precost_unit_price)) > 15  ? true : false;
            //                                 this.alert_msg = this.alert_flag ? `Costing UOM is ${singleBom.uom} which may be incorrect beacuse costing unit price ${singleBom.precost_unit_price} and ${t.tex_name} current per ${singleBom.uom} price ${parseFloat(price).toFixed(8)} has a difference` : null;
            //                             }else{
            //                                 price = (parseFloat(t.pi_price)/parseInt(t.length)) * parseFloat(t.unit_consumption||0);
            //                                 this.alert_flag = this.calculateGapPercentage(parseFloat(price),parseFloat(singleBom.precost_unit_price)) ? true : false;
            //                                 this.alert_msg = this.alert_flag ? `Costing UOM is ${singleBom.uom} which may be incorrect beacuse costing unit price ${singleBom.precost_unit_price} and ${t.tex_name} current per ${singleBom.uom} price ${parseFloat(price).toFixed(8)} has a difference` : null;
            //                             }
            //                             if(this.alert_flag)
            //                             {
            //                                 $.notify(this.alert_msg,'error');
            //                                 flag = 1;
            //                             }
            //                         }
            //                     });
            //                 });
            //             });
            //         });
            //     });
            if (flag === 0 && parseInt(this.totalPiQty) > 0) {
                let formData = new FormData();
                let files = this.attachments;
                this.inputs.pi_details = this.singleBoms;
                this.inputs.total_pi_qty = this.totalPiQty
                // this.inputs.total_booking_require_qty = this.totalBookingRequireQty
                this.inputs.total_pi_value = this.final_total_booking_value
                this.inputs.booking_master = this.booking_master;
                formData.append("files", files);
                const config = {headers: {"Content-Type": "multipart/form-data"}};
                formData.append("inputs", JSON.stringify(this.inputs));
                $('.app-loader').show();
                axios.post(this.url + '/merch/pi', formData, config)
                    .then(response => {
                        $('.app-loader').hide();
                        if (response.data.type === 'success') {
                            $.notify('Data Has Been Saved Successfully', 'success');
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
        setTexBrand(orderDeta) {
            Object.values(orderDeta.orderPo).forEach((po) => {
                Object.values(po.shades).forEach((shade) => {
                    Object.values(shade.tex).forEach((tex) => {
                        tex.brand = this.brand;
                    });
                });
            });
        },
        addMoreRow() {
            this.po = JSON.parse(JSON.stringify(this.singleBom.orderDetails[0].orderPo[0]));

            const texCount = this.po.texCount;
            let texData = JSON.parse(JSON.stringify(texCount));
            Object.values(texData).forEach((t) => {
                t.brand = this.brand;
                t.unit_consumption = 0;
                t.req_qty = 0;
                t.total_value = 0;
            });
            const tex_list = JSON.parse(JSON.stringify(texData));
            let new_row = {
                color_name: "",
                clr_id: "",
                remarks: "",
                additional_color: "",
                size_length: "",
                tex_count: "",
                thread_brand: "",
                po_id: "",
                qty: 0,
                req_qty: 0,
                req_value: 0,
                booking_qty: 0,
                booking_max_qty: 0,
                shades: [
                    {
                        shade_id: '',
                        remarks: '',
                        tex: tex_list,
                        total_price: 0,
                        total_booking_qty: 0,
                        total_value: 0,
                    }
                ],
                texCount: texCount,
                totalTexCount: this.po.totalTexCount,
                booking_consumption: 0,
                booking_unit_price: 0,
                variation_unit_price: 0,
                booking_value: 0,
                total_booking_price: 0,
                checked: true,
            };
            this.singleBom.orderDetails[0].orderPo.push(new_row);
            setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
        },
        removeRow(index) {
            this.singleBom.orderDetails[0].orderPo.splice(index, 1);
            this.onLoadTotalCalculation();
            $('.tooltip').remove();
        },
        addMoreShade(d) {

            Object.values(d.texCount).forEach((tex) => {
                tex.brand = this.brand;
            });
            const texCount = d.texCount;
            let tex = JSON.parse(JSON.stringify(texCount));

            let texData = tex;

            let first_po_shade_tex = this.singleBom.orderDetails[0].orderPo[0].shades[0].tex;
            if (d.clr_id) {
                Object.values(texData).forEach((txData) => {
                    // Object.values(first_po_shade_tex).forEach((tex) => {
                    //     if(parseInt(tex.id) === parseInt(txData.id) && parseInt(tex.req_qty) > 0){
                    //         txData.brand = tex.brand;
                    //         txData.unit_consumption = tex.unit_consumption ? parseFloat(tex.unit_consumption) : 0;
                    //         let len = parseInt(txData.length);
                    //         let bk_qty = len > 0 ? Math.round((this.singleBom.orderDetails[0].orderPo[0].qty * txData.unit_consumption) / len) : 0;
                    //         txData.req_qty = bk_qty < 1 && bk_qty > 0 ? 1 : bk_qty;
                    //         txData.total_value = ((txData.req_qty > 0 ? parseFloat(txData.req_qty) : 0) * (txData.price > 0 ? parseFloat(txData.price) : 0)).toFixed(4);
                    //     }
                    // });
                    txData.brand = tex.brand;
                    txData.unit_consumption = 0;
                    let len = parseInt(txData.length);
                    let bk_qty = 0;
                    txData.req_qty = 0;
                    txData.total_value = 0;
                });
            }
            d.shades.push({
                shade_id: '',
                remarks: '',
                tex: texData,
                total_price: 0,
                total_booking_qty: 0,
                total_value: 0,
            });

            this.onLoadTotalCalculation();
            setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
        },
        removeShade(d, index) {
            d.shades.splice(index, 1);
            this.onLoadTotalCalculation();
            $('.tooltip').remove();
        },
        showTexModal(s, tex, bomIndx, odIndx, dIndx, sIndx, tIndx) {
            if (s.shade_id) {
                this.oldTaxValue = {
                    booking_price: tex.booking_price,
                    booking_qty: tex.booking_qty,
                    brand: tex.brand,
                    details_id: tex.details_id,
                    id: tex.id,
                    length: tex.length,
                    pi_price: tex.pi_price,
                    pi_qty: tex.pi_qty,
                    pi_unit_consumption: tex.pi_unit_consumption,
                    pi_value: tex.pi_value,
                    price: tex.price,
                    price_difference: tex.price_difference,
                    req_qty: tex.req_qty,
                    supplier_id: tex.supplier_id,
                    tex_name: tex.tex_name,
                    total_value: tex.total_value,
                    unit_consumption: tex.unit_consumption,
                }
                // $(`#modal-btn-${bomIndx}-${odIndx}-${dIndx}-${sIndx}-${tIndx}`).click()
                $(`#tax-modal-${bomIndx}-${odIndx}-${dIndx}-${sIndx}-${tIndx}`).appendTo("body").modal('show');
                $('.tax-input').removeClass('bg-yellow')
                $(`#style-${bomIndx}-${odIndx}-${dIndx}-${sIndx}-${tIndx}`).addClass('bg-yellow')
            } else {
                $.notify("Please select shade first!", 'error');
                $('.modal-close').click()
            }
        },
        // totalGarmentsQty() {
        //     let total_garments_qty = 0;
        //     Object.values(this.singleBom.orderDetails[0].orderPo).forEach((po) => {
        //         if (parseFloat(po.qty) > 0 && po.color_name && po.checked) {
        //             total_garments_qty += parseFloat(po.qty);
        //         } else {
        //             total_garments_qty += 0;
        //         }
        //         console.log(po.qty);
        //     });
        //     this.garments_qty = parseFloat(total_garments_qty).toFixed(4);
        //     if (parseFloat(total_garments_qty) > parseFloat(this.singleBom.garments_qty)) {
        //         $.notify("Booking garments quantity must less than or equal order garments quantity!", 'error');
        //         this.qtyFlag = true;
        //     }
        // },
        threadGarmentQty(d, orderDeta) {
            if (isNaN(d.qty) || parseFloat(d.qty) < 0) {
                d.qty = 0;
                $.notify("Garment quantity must be numeric value and greater than 0!", 'error');

            } else {
                let shade_booking_price = 0;
                let shade_total_value = 0;
                let total_order_price = orderDeta.orderBom.total_price;
                let total_booking_price = 0;
                let total_booking_qty = 0;
                let total_garments_qty = 0;
                Object.values(orderDeta.orderPo).forEach((po) => {
                    if (parseFloat(po.qty) > 0 && po.color_name) {
                        total_garments_qty += parseFloat(po.qty);
                    } else {
                        total_garments_qty += 0;
                    }
                });
                this.garments_qty = parseFloat(total_garments_qty).toFixed(4);
                orderDeta.orderBom.garments_qty = parseFloat(this.garments_qty).toFixed(4);
                this.qtyFlag = false;
                if (parseFloat(this.garments_qty) > parseFloat(this.singleBom.garments_qty)) {
                    this.qtyFlag = true;
                    $.notify('Total booking garments quantity must be less than or equal to total order garments quantity!', 'error');
                }
                Object.values(d.shades).forEach((s) => {
                    Object.values(s.tex).forEach((t) => {
                        if (parseFloat(t.unit_consumption) > 0 && s.shade_id) {
                            let qty = d.qty > 0 ? d.qty : 0;
                            let len = parseInt(t.length);
                            let bk_qty = Math.round((d.qty * t.unit_consumption) / len);
                            t.req_qty = bk_qty < 1 && bk_qty > 0 ? 1 : bk_qty;
                            t.booking_price = t.length > 0 ? ((t.unit_consumption * (t.price > 0 ? parseFloat(t.price) : 0)) / parseInt(t.length)).toFixed(4) : 0;
                            t.total_value = ((t.req_qty > 0 ? parseFloat(t.req_qty) : 0) * (t.price > 0 ? parseFloat(t.price) : 0)).toFixed(4);
                            // if(parseFloat(t.price) > 0)
                            // {
                            //     shade_booking_price += parseFloat(t.booking_price);
                            // }else{
                            //     shade_booking_price += 0;
                            // }
                            if (parseFloat(t.total_value) > 0) {
                                shade_total_value += parseFloat(t.total_value);
                            } else {
                                shade_total_value += 0;
                            }
                        } else {
                            shade_booking_price += 0;
                            shade_total_value += 0;
                        }
                    });
                    s.total_price = shade_booking_price ? parseFloat(shade_booking_price).toFixed(4) : 0;
                    s.total_value = shade_total_value ? parseFloat(shade_total_value).toFixed(4) : 0;
                });
                this.onLoadTotalCalculation();


            }
        },
        calculateGapPercentage(value1, value2) {
            const largerValue = Math.max(value1, value2);
            const smallerValue = Math.min(value1, value2);
            if (largerValue === 0) {
                return 0;
            }
            const gapPercentage = ((largerValue - smallerValue) / largerValue) * 100;
            return gapPercentage;
        },
        priceAlert(singleBom,t)
        {
            this.alert_flag = false;
            this.alert_msg = null;
            let price = 0;
            if(singleBom.uom === 'Cone')
            {
                price = t.pi_price;
                if(parseFloat(price) > parseFloat(singleBom.precost_unit_price))
                {
                    this.alert_flag = this.calculateGapPercentage(parseFloat(price), parseFloat(singleBom.precost_unit_price)) > 30  ? true : false;
                    this.alert_msg = this.alert_flag ? `Costing UOM is ${singleBom.uom}, unit price ${singleBom.precost_unit_price} and current unit price ${parseFloat(price)} has a difference` : null;
                }
            }else if(singleBom.uom === 'Meter')
            {
                price = parseFloat(t.pi_price)/parseInt(t.length);
                this.alert_flag = this.calculateGapPercentage(parseFloat(price),parseFloat(singleBom.precost_unit_price)) > 30  ? true : false;
                this.alert_msg = this.alert_flag ? `Costing UOM is ${singleBom.uom} which may be incorrect beacuse costing unit price ${singleBom.precost_unit_price} and current per ${singleBom.uom} price ${parseFloat(price).toFixed(8)} has a difference` : null;
            }else{
                price = (parseFloat(t.pi_price)/parseInt(t.length)) * parseFloat(t.unit_consumption||0);
                this.alert_flag = this.calculateGapPercentage(parseFloat(price),parseFloat(singleBom.precost_unit_price)) > 30 ? true : false;
                this.alert_msg = this.alert_flag ? `Costing UOM is ${singleBom.uom} which may be incorrect beacuse costing unit price ${singleBom.precost_unit_price} and current per ${singleBom.uom} price ${parseFloat(price).toFixed(8)} has a difference` : null;
            }

        },
        unitConsumption(singleBom,t, qty) {
            console.log(t, qty)
            if (isNaN(t.pi_unit_consumption) || parseFloat(t.pi_unit_consumption) < 0) {
                t.pi_unit_consumption = '';
                $.notify("Booking consumption must be numeric value and greater than 0!", 'error');

            } else {
                let len = parseInt(t.length);
                let cons = t.pi_unit_consumption ? parseFloat(t.pi_unit_consumption) : 0;
                // if(parseFloat(t.pi_price) > 0)
                // {
                //    this.priceAlert(singleBom,t);
                // }
                if (this.booking_master.mr_buyer_b_id === '49') {
                    qty = qty + 100;
                    const pct = this.gstar_range.find(r => qty >= r.min && (r.max === null || qty <= r.max))?.pct || 0;
                    qty = Math.round(qty + (qty * pct));
                }
                let bk_qty = Math.round((qty * cons) / len);
                t.pi_qty = bk_qty < 1 && bk_qty > 0 ? 1 : bk_qty;
                // t.booking_price = t.length > 0 ? ((cons * (t.price > 0 ? parseFloat(t.price) : 0))/parseInt(t.length)).toFixed(4) : 0;
                t.pi_value = ((t.pi_qty > 0 ? parseFloat(t.pi_qty) : 0) * (t.pi_price > 0 ? parseFloat(t.pi_price) : 0)).toFixed(2);
                // console.log(t);
            }

        },
        conePrice(singleBom,t, qty) {
            if (isNaN(t.pi_price) || parseFloat(t.pi_price) < 0) {
                t.pi_price = '';
                $.notify("Booking cone price must be numeric value and greater than 0!", 'error');

            } else {
                let len = parseInt(t.length);
                let cons = t.pi_unit_consumption ? parseFloat(t.pi_unit_consumption) : 0;
                // if(parseFloat(t.pi_price) > 0)
                // {
                //    this.priceAlert(singleBom,t);
                // }
                if (this.booking_master.mr_buyer_b_id === '49') {
                    qty = qty + 100;
                    const pct = this.gstar_range.find(r => qty >= r.min && (r.max === null || qty <= r.max))?.pct || 0;
                    qty = Math.round(qty + (qty * pct));
                }
                if (!t.pi_qty) {
                    let bk_qty = Math.round((qty * cons) / len);
                    t.pi_qty = bk_qty < 1 && bk_qty > 0 ? 1 : bk_qty;
                }

                // t.booking_price = t.length > 0 ? ((cons * (t.price > 0 ? parseFloat(t.price) : 0))/parseInt(t.length)).toFixed(4) : 0;
                t.pi_value = ((t.pi_qty > 0 ? parseFloat(t.pi_qty) : 0) * (t.pi_price > 0 ? parseFloat(t.pi_price) : 0)).toFixed(2);
                // console.log(t);
            }

        },
        coneConsumption(singleBom,t, qty) {
            if (isNaN(t.pi_qty) || parseFloat(t.pi_qty) < 0) {
                t.pi_qty = '';
                $.notify("Booking cone quantity must be numeric value and greater than 0!", 'error');

            } else {
                let len = parseInt(t.length);
                let cons = t.pi_unit_consumption ? parseFloat(t.pi_unit_consumption) : 0;
                // if(parseFloat(t.pi_price) > 0)
                // {
                //    this.priceAlert(singleBom,t);
                // }
                if (this.booking_master.mr_buyer_b_id === '49') {
                    qty = qty + 100;
                    const pct = this.gstar_range.find(r => qty >= r.min && (r.max === null || qty <= r.max))?.pct || 0;
                    qty = Math.round(qty + (qty * pct));
                }
                let bk_qty = Math.round((qty * cons) / len);
                t.pi_qty = t.pi_qty > 0 ? t.pi_qty : (bk_qty < 1 && bk_qty > 0 ? 1 : bk_qty);
                // t.booking_price = t.length > 0 ? ((cons * (t.price > 0 ? parseFloat(t.price) : 0))/parseInt(t.length)).toFixed(4) : 0;
                t.pi_value = ((t.pi_qty > 0 ? parseFloat(t.pi_qty) : 0) * (t.pi_price > 0 ? parseFloat(t.pi_price) : 0)).toFixed(2);
                // console.log(t);
            }

        },
        closeTexModal(t, s, orderDeta) {

            t.pi_unit_consumption = this.oldTaxValue.pi_unit_consumption;
            t.req_qty = this.oldTaxValue.req_qty;
            t.pi_qty = this.oldTaxValue.pi_qty;
            t.total_value = this.oldTaxValue.total_value;
            let shade_booking_price = 0;
            let shade_total_value = 0;
            let total_booking_price = 0;
            let total_item = 0;
            Object.values(s.tex).forEach((tex) => {
                if (parseFloat(tex.pi_unit_consumption) > 0) {
                    // if(parseFloat(tex.price) > 0)
                    // {
                    //     shade_booking_price += parseFloat(tex.booking_price);
                    // }else{
                    //     shade_booking_price += 0;
                    // }
                    if (parseFloat(tex.total_value) > 0) {
                        shade_total_value += parseFloat(tex.total_value);
                    } else {
                        shade_total_value += 0;
                    }
                }
            });

            s.total_price = shade_booking_price ? parseFloat(shade_booking_price).toFixed(2) : 0;
            s.total_value = shade_total_value ? parseFloat(shade_total_value).toFixed(2) : 0;
            this.onLoadTotalCalculation();
            this.oldTaxValue = {}
            // Object.values(orderDeta.orderPo).forEach((po) => {
            //     Object.values(po.shades).forEach((shade) => {
            //         Object.values(shade.tex).forEach((tex) => {
            //             if(parseFloat(tex.pi_unit_consumption) > 0){
            //                 if(parseFloat(tex.booking_price) > 0)
            //                 {
            //                     total_booking_price += parseFloat(tex.booking_price);
            //                 }else{
            //                     total_booking_price += 0;
            //                 }
            //             }
            //         });
            //     });
            // });
            // orderDeta.orderBom.total_booking_price = parseFloat(total_booking_price).toFixed(4);
            setTimeout(() => {
                $('.tax-input').removeClass('bg-yellow')
                $('.modal-close').click()
            }, 200);
        },
        confirmTexData(singleBom,t, s, d, orderDeta) {
            // if(parseFloat(t.pi_price) > 0)
            // {
            //     this.priceAlert(singleBom,t);
            // }
            // if(this.alert_flag)
            // {
            //     return;
            // }
            if (t.brand) {
                if (t.unit_consumption || parseFloat(t.unit_consumption) == 0) {
                    let shade_booking_price = 0;
                    let shade_total_value = 0;
                    let shade_booking_qty = 0;
                    let total_order_price = orderDeta.orderBom.total_price;
                    let total_booking_price = 0;
                    let total_booking_qty = 0;
                    let total_item = 0;

                    //Shade
                    Object.values(s.tex).forEach((tex) => {
                        if (parseFloat(tex.pi_unit_consumption) > 0) {

                            if (parseFloat(tex.pi_value) > 0) {
                                shade_total_value += parseFloat(tex.pi_value);
                            } else {
                                shade_total_value += 0;
                            }
                        }
                        if (parseFloat(tex.pi_qty) > 0) {
                            shade_booking_qty += parseFloat(tex.pi_qty);
                        } else {
                            shade_booking_qty += 0;
                        }
                    });

                    s.total_pi_price = shade_booking_price ? parseFloat(shade_booking_price).toFixed(4) : 0;
                    s.total_pi_value = shade_total_value ? parseFloat(shade_total_value).toFixed(2) : 0;

                    setTimeout(() => {
                        this.onLoadTotalCalculation();
                        $('.modal-close').click()
                        $('.tax-input').removeClass('bg-yellow')
                    }, 200);
                    // }

                } else {
                    $.notify("Please insert booking consumption!", 'error');
                }
            } else {
                $.notify("Please select brand!", 'error');

            }

        },

        onLoadTotalCalculation() {
            this.totalGarmentQty = 0
            this.singleBoms.map((singleBom, index) => {
                let total_booking_price = 0;
                let total_booking_qty = 0;
                let total_booking_value = 0;
                let total_garments_qty = 0;
                Object.values(singleBom.orderDetails[0].orderPo).forEach((po) => {

                    if (po.checked) {
                        if (parseFloat(po.qty) > 0 && po.color_name) {
                            total_garments_qty += parseFloat(po.qty);
                        }
                        Object.values(po.shades).forEach((shade) => {
                            let shade_total_value = 0;
                            Object.values(shade.tex).forEach((tex) => {
                                // if(parseFloat(tex.unit_consumption) > 0){
                                //     if(parseFloat(tex.booking_price) > 0)
                                //     {
                                //         total_booking_price += parseFloat(tex.booking_price);
                                //     }else{
                                //         total_booking_price += 0;
                                //     }
                                // }
                                if (parseFloat(tex.pi_qty) > 0) {
                                    total_booking_qty += parseFloat(tex.pi_qty);
                                } else {
                                    total_booking_qty += 0;
                                }
                                if (parseFloat(tex.pi_value) > 0) {
                                    shade_total_value += parseFloat(tex.pi_value);
                                } else {
                                    shade_total_value += 0;
                                }
                            });
                            if (parseFloat(shade_total_value) > 0) {
                                shade.total_pi_value = parseFloat(shade_total_value).toFixed(2);
                                total_booking_value += parseFloat(shade_total_value);
                            } else {
                                shade.total_pi_value = 0;
                                total_booking_value += 0;
                            }
                        });
                    }
                });

                // if (parseFloat(total_garments_qty) > parseFloat(singleBom.garments_qty)) {
                //     $.notify("Booking garments quantity must less than or equal order garments quantity!", 'error');
                // }
                singleBom.total_garments_qty = total_garments_qty;

                // this.singleBom.orderDetails[0].orderBom.total_booking_price = parseFloat(total_booking_price).toFixed(4);
                singleBom.orderDetails[0].orderBom.total_pi_qty = parseInt(Math.round(total_booking_qty));
                singleBom.orderDetails[0].orderBom.total_pi_value = parseFloat(total_booking_value).toFixed(2);
                this.totalGarmentQty += parseInt(singleBom.total_garments_qty)
                // singleBom.orderDetails[index].orderBom.total_booking_value = (parseFloat(singleBom.orderDetails[index].orderBom.total_booking_price) * parseInt(singleBom.orderDetails[index].orderBom.total_booking_qty)).toFixed(4);
                // if(parseFloat(total_booking_price) > parseFloat(total_order_price))
                // {
                //     this.priceFlag = true;
                //     $.notify("Order total booking price must be less than or equal to order total price!", 'error');
                // }else{
                //     this.priceFlag = false;
                // }
            })
            this.select_block_pi();
        },
        setSameTexValue(t, d, orderDeta) {
            let first_po_shade_tex = {};
            let shade_tex = d.shades[0].tex;
            if (Object.values(shade_tex).filter((tex) => parseInt(tex.id) === parseInt(t.id)).length > 0) {
                first_po_shade_tex = Object.values(shade_tex).filter((tex) => {
                    return parseInt(tex.id) === parseInt(t.id);
                })[0];
                Object.values(orderDeta.orderPo).forEach((po) => {
                    if (po.clr_id && po.checked) {
                        Object.values(po.shades).forEach((shade) => {
                            Object.values(shade.tex).forEach((tex) => {
                                if (parseInt(tex.id) === parseInt(first_po_shade_tex.id) && !parseInt(tex.req_qty) > 0) {
                                    tex.brand = first_po_shade_tex.brand;
                                    tex.unit_consumption = first_po_shade_tex.unit_consumption ? parseFloat(first_po_shade_tex.unit_consumption) : 0;
                                    let len = parseInt(tex.length);
                                    let bk_qty = len > 0 ? Math.round((po.qty * tex.unit_consumption) / len) : 0;
                                    tex.req_qty = bk_qty < 1 && bk_qty > 0 ? 1 : bk_qty;
                                    tex.total_value = ((tex.req_qty > 0 ? parseFloat(tex.req_qty) : 0) * (tex.price > 0 ? parseFloat(tex.price) : 0)).toFixed(4);
                                }
                            });
                        });
                    }
                });
            } else {
                console.log('Not Matched');
            }
        },
        getShadeTexPreviousConsumption(d, s) {

            if (d.clr_id) {
                let texes = [];
                axios.post('/merch/thread-consumption-data', {
                    clr_id: d.clr_id,
                    shade_id: s.shade_id,
                    tex: s.tex
                })
                    .then(response => {
                        // console.log(response.data)
                        if (response.data.type === 'success') {
                            texes = response.data.shades;
                            Object.values(s.tex).forEach((tex) => {
                                if (texes.filter((t) => parseInt(t.tex_id) == parseInt(tex.id))[0]) {
                                    tex.unit_consumption = parseFloat(texes.filter((t) => parseInt(t.tex_id) == parseInt(tex.id))[0].unit_consumption);
                                    tex.brand = parseInt(texes.filter((t) => parseInt(t.tex_id) == parseInt(tex.id))[0].brand);
                                    let len = parseInt(tex.length);
                                    let bk_qty = len > 0 ? Math.round((d.qty * tex.unit_consumption) / len) : 0;
                                    tex.req_qty = bk_qty < 1 && bk_qty > 0 ? 1 : bk_qty;
                                    tex.total_value = ((tex.req_qty > 0 ? parseFloat(tex.req_qty) : 0) * (tex.price > 0 ? parseFloat(tex.price) : 0)).toFixed(4);
                                } else {
                                    tex.unit_consumption = 0;
                                    tex.brand = this.brand;
                                    let len = parseInt(tex.length);
                                    let bk_qty = 0;
                                    tex.req_qty = 0;
                                    tex.total_value = 0;
                                }
                            });

                        } else {
                            Object.values(s.tex).forEach((tex) => {
                                tex.unit_consumption = 0;
                                tex.brand = this.brand;
                                let len = parseInt(tex.length);
                                let bk_qty = 0;
                                tex.req_qty = 0;
                                tex.total_value = 0;
                            });
                            $.notify(response.data.message, response.data.type);

                        }
                        this.onLoadTotalCalculation();

                    })
                    .catch(error => {
                        console.log(error)
                        this.errors = true;
                    })
            }

        }

    },
    computed: {
        // totalGarmentQty() {
        //     return parseInt(this.singleBoms.reduce((total, {garments_qty}) => total + garments_qty, 0))
        // },
        totalPiQty() {
            return parseInt(Math.round(this.singleBoms.reduce((total, singleBom, index) => total + singleBom.orderDetails[0].orderBom.total_pi_qty, 0)))
        },
        totalBookingQty() {
            return parseInt(Math.round(this.singleBoms.reduce((total, singleBom, index) => total + singleBom.orderDetails[0].orderBom.total_booking_qty, 0)))
        },
        totalPiValue: {
            get() {
                return this.final_total_pi_value = parseFloat(this.singleBoms.reduce((total, singleBom, index) => parseFloat(total) + parseFloat(singleBom.orderDetails[0].orderBom.total_pi_value), 0.00)).toFixed(2);
            },
            set(newValue) {
                const new_value = parseFloat(newValue);
                const totalPiValue = parseFloat(this.totalPiValue);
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
.column_section_content {
    height: 355px;
    overflow: auto;
    width: auto;
}

.scolumn_section_content {
    height: 278px;
    overflow: auto;
    width: auto;
}

.v-expansion-panel-header {
    background: white;
    border: 1px solid #ccc;
    width: 100%;
    display: flex;
    justify-content: space-between;
    padding: 5px;
    margin-bottom: 20px;
    border-radius: 5px;
}

.color-panel .v-expansion-panel-content {
    position: absolute !important;
    background: white;
    z-index: 999;
    min-width: 100%;
    box-shadow: 0 1px 1px rgb(0 0 0 / 50%);
    top: 34px;
}

.add-more-icon {
    position: absolute;
    top: 35%;
    left: 3px;
    font-size: 20px;
}

.tex-head {
    background: #ceebee;
}

.toolTip {
    width: 100%;
    height: 100%;
    position: fixed;
    top: 0;
    /* height: 170px; */
    margin: 0 auto;
    left: 0;
    background: rgba(0, 0, 0, 0.28);
    display: block;
    margin-bottom: 5px;
    padding: 5px;
    pointer-events: none;
    transform: translateY(10px);
    transition: all .25s ease-out;
    -ms-box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
    -o-box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
    box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
    border-radius: 5px;
    text-align: center;
    z-index: 999;
    border: 1px solid #0badbf;
    opacity: 1;
    pointer-events: auto;
    -webkit-transform: translateY(0px);
    -moz-transform: translateY(0px);
    -ms-transform: translateY(0px);
    -o-transform: translateY(0px);
    transform: translateY(0px);
}

.toolTip .tex-modal {
    top: 100px;
    width: 900px;
    margin: 0 auto;
    background: white;
    border-radius: 5px;
}

.toolTip input {
    z-index: 9999;
}

.bg-yellow {
    background-color: yellow !important;
}
</style>

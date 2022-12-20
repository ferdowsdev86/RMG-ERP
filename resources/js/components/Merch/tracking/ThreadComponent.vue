<template>
    <div class="col-md-12">
        <div class="row">
            <div class='col-sm-2'>
                <div class="form-group has-float-label">
                    <input type="text" class="form-control" id="order-no" :value="singleBom.order_code"
                        placeholder="Order No" autocomplete="off" readonly>
                    <label for="order-no">Order No</label>
                </div>
                <!-- <div class="form-group has-float-label select-search-group">
                    <v-select v-model="singleBom.sample_id" :options="samples" label="code" id="sample"
                        :reduce="(sample) => sample.id" placeholder="Type To Search Sample ...">
                        <template slot="no-options">Type To Search Sample ...</template>
                    </v-select>
                    <label for="sample">Sample</label>
                </div> -->
            </div>
            <div class='col-sm-2'>
                <div class="form-group has-float-label">
                    <input type="text" class="form-control" id="item-name" :value="singleBom.item_name"
                        placeholder="Item Name" readonly>
                    <label for="item-name">Item Name</label>
                </div>
            </div>

            <div class='col-sm-4'>
                <div class="form-group has-float-label">
                    <input type="text" class="form-control" id="article" :value="singleBom.article_name"
                        placeholder="Article" readonly>
                    <label for="article">Article </label>
                </div>
            </div>
            <div class="col-md-4 color-panel">
                <v-expansion-panels>
                    <v-expansion-panel>
                        <v-expansion-panel-header>Available Color</v-expansion-panel-header>
                        <v-expansion-panel-content>
                            <div class="custom-control custom-checkbox custom-checkbox-color-check pl-5"
                                v-for="color in singleBom.orderDetails[0].orderPo" :key="color.clr_id">
                                <template v-if="color.clr_id">
                                    <input type="checkbox" v-model="color.checked" @change="onLoadTotalCalculation"
                                        :id="'top-' + color.clr_id" checked="checked"
                                        class="custom-control-input bg-primary sta" />
                                    <label :for="'top-' + color.clr_id" class="custom-control-label capitalize">{{
                                            color.color_name
                                    }} | {{ color.remarks }} | {{ color.additional_color }}</label>
                                </template>

                            </div>
                        </v-expansion-panel-content>
                    </v-expansion-panel>
                </v-expansion-panels>
            </div>
        </div>
        <div class='row'>
            <table class="table table-bordered table-fixed table-head table-quick" id="itemList">

                <tbody class="xyz-body" v-for="(orderDeta, k) in singleBom.orderDetails" style="position:relative;">
                    <tr class="active">
                        <td class="sticky-heading table-warning" style="width:200px;">
                            <v-select v-model="brand" :options="thread_brands" label="name"
                                :reduce="(brand) => brand.id" @input="setTexBrand(orderDeta)"
                                placeholder="Choose Brand..." id="item-thread-brand"
                                style="width:200px;background:white;">

                            </v-select>
                        </td>
                        <td class="text-center">
                            <a class="font-weight-bold text-primary" data-toggle="tooltip" data-placement="top" title=""
                                data-original-title="Total Garments Quantity"> {{
                                        parseInt(singleBom.garments_qty)
                                }}</a>
                        </td>
                        <td></td>
                        <td></td>
                        <td class="text-center sticky-heading"
                            :colspan="singleBom.orderDetails[0].orderPo[0].totalTexCount">
                            <a class="font-weight-bold text-primary" data-toggle="tooltip" data-placement="top" title=""
                                data-original-title="Unit Consumption"> {{ parseFloat(singleBom.consumption) +
                                        parseFloat(singleBom.extra_qty)
                                }}</a>
                        </td>
                        <td class="text-center sticky-heading"></td>

                    </tr>
                    <tr class="bg-primary">
                        <td class="text-center font-weight-bold sticky-heading">Color</td>
                        <td class="text-center font-weight-bold sticky-heading" style="width:110px;">Garment Qty</td>
                        <td class="text-center font-weight-bold sticky-heading">Shade</td>
                        <td class="text-center font-weight-bold sticky-heading" style="width:150px;">Remarks</td>
                        <td class="text-center font-weight-bold sticky-heading"
                            :colspan="singleBom.orderDetails[0].orderPo[0].totalTexCount">Tex</td>
                        <td class="text-center font-weight-bold sticky-heading">Total Value</td>
                    </tr>

                    <template v-for="(d, dIndx) in orderDeta.orderPo">
                        <template v-if="d.checked">
                            <template v-for="(s, sIndx) in d.shades">
                                <tr v-for="(m, mIndx) in texCountArray" :key="dIndx + '_' + sIndx + '_' + mIndx">
                                    <td v-if="sIndx == 0 && mIndx == 0" :rowspan="d.shades.length * 2">
                                        <p v-if="d.color_name">
                                            <span v-if="fields.buyer_id === '68'">{{ d.color_name }} | {{ d.remarks }} |
                                                {{ d.additional_color }}</span>
                                            <span v-else>{{ d.color_name }}</span>
                                        </p>
                                        <p v-else>
                                            <a data-toggle="tooltip" data-placement="top" title=""
                                                data-original-title="Remove" @click="removeRow(dIndx)">
                                                <i class="fa fa-minus-square text-danger"
                                                    style="float:left;font-size:20px;"></i>
                                            </a>
                                        </p>

                                    </td>
                                    <td v-if="sIndx == 0 && mIndx == 0" :rowspan="d.shades.length * 2"
                                        class="text-center" :class="d.qty ? 'table-warning' : 'table-danger'">
                                        <input type="text" v-model="d.qty" class="form-control text-center bg-white"
                                            :id="`garment_qty_${dIndx}`" style="width:100px;"
                                            @input="threadGarmentQty(d, orderDeta)">
                                    </td>
                                    <td :class="s.shade_id ? 'table-warning' : 'table-danger'" v-if="mIndx == 0"
                                        :rowspan="texCountArray.length"
                                        style="position:relative;padding-left:25px;width:170px;">
                                        <a v-if="parseInt(sIndx) === 0" data-toggle="tooltip" data-placement="top"
                                            title="" data-original-title="Add More Shade" @click="addMoreShade(d)">
                                            <i class="fa fa-plus-circle text-success add-more-icon"></i>
                                        </a>
                                        <a v-if="parseInt(sIndx) !== 0" data-toggle="tooltip" data-placement="top"
                                            title="" data-original-title="Remove" @click="removeShade(d, sIndx)">
                                            <i class="fa fa-minus-circle text-danger add-more-icon"></i>
                                        </a>
                                        <v-select v-model="s.shade_id" :disabled="!d.qty" :options="shades"
                                            @input="d.clr_id ? getShadeTexPreviousConsumption(d, s) : getAdditionalShadeTexPreviousConsumption(d, s)"
                                            label="shade_name" :reduce="shade => shade.id" placeholder="Choose Shade..."
                                            :id="`item-thread-shade-${k}`" style="width:150px;background:white;">

                                        </v-select>
                                    </td>
                                    <td v-if="mIndx == 0" :rowspan="texCountArray.length">
                                        <input type="text" v-model="s.remarks" class="form-control text-left bg-white"
                                            :id="`remarks_${k}`" style="width:150px;">
                                    </td>
                                    <template v-if="mIndx == 0">
                                        <template v-for="(t, tIndx) in s.tex">
                                            <td :key="tIndx + '_' + mIndx + '_' + sIndx + '_' + dIndx"
                                                class="text-center tex-head">
                                                <a data-toggle="tooltip" data-placement="top" title=""
                                                    :data-original-title="`Brand: ${t.brand ? t.brand : ''}, Length: ${t.length}, Consumption: ${t.unit_consumption ? t.unit_consumption : 0}, Price: ${t.price}, Total Value: ${t.total_value ? t.total_value : 0}`">{{
                                                            t.tex_name
                                                    }}</a>
                                            </td>
                                        </template>
                                    </template>
                                    <template v-if="mIndx == 1">

                                        <td v-for="(t, tIndx) in s.tex"
                                            :key="tIndx + '_' + mIndx + '_' + sIndx + '_' + dIndx"
                                            @click="showTexModal(s, dIndx, sIndx, tIndx)"
                                            :class="texModal === dIndx + '-' + sIndx + '-' + tIndx ? 'bg-yellow' : ''"
                                            class="text-center tooltip-wrapper"
                                            style="position:relative;cursor:pointer;">
                                            <div v-if="texModal === dIndx + '-' + sIndx + '-' + tIndx" class="toolTip">
                                                <div class="col-md-12 tex-modal">

                                                    <div class="row p-2">
                                                        <div class="col-md-12 text-center p-2 mb-3"
                                                            style="border-bottom:1px solid #eee;">
                                                            <b>Tex: {{ t.tex_name }}</b>
                                                        </div>
                                                        <div class="col-md-12 px-0">
                                                            <table class="table table-bordered">
                                                                <tbody>
                                                                    <tr class="bg-primary">
                                                                        <td class="text-center" style="width:200px;">
                                                                            Brand</td>
                                                                        <td class="text-center">Length</td>
                                                                        <td class="text-center" style="width:170px;">
                                                                            Consumption (Meter)</td>
                                                                        <td class="text-center">Unit Price</td>
                                                                        <td class="text-center" style="width:115px;">
                                                                            Cone Quantity</td>
                                                                        <td class="text-center" style="width:100px;">
                                                                            Total Value</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="text-center"
                                                                            :class="t.brand ? 'table-warning' : 'table-danger'">
                                                                            <v-select v-model="t.brand"
                                                                                :options="thread_brands" label="name"
                                                                                :reduce="(brand) => brand.id"
                                                                                placeholder="Choose Brand..."
                                                                                id="item-thread-brand" class="bg-white">

                                                                            </v-select>
                                                                        </td>
                                                                        <td class="text-center">{{ t.length }}</td>
                                                                        <td class="text-center"
                                                                            :class="t.unit_consumption ? 'table-warning' : 'table-danger'">
                                                                            <input type="text"
                                                                                :id="`unit_consumption-${sIndx + tIndx}`"
                                                                                v-model="t.unit_consumption"
                                                                                @input="unitConsumption(t, d.qty)"
                                                                                class="form-control text-right bg-white">
                                                                        </td>
                                                                        <td class="text-right"
                                                                            :class="t.price ? 'table-warning' : 'table-danger'">
                                                                            <input type="text"
                                                                                :id="`price-${sIndx + tIndx}`"
                                                                                v-model="t.price"
                                                                                @input="conePrice(t, d.qty)"
                                                                                class="form-control text-right bg-white">
                                                                        </td>
                                                                        <td class="text-right"
                                                                            :class="t.req_qty ? 'table-warning' : 'table-danger'">
                                                                            <input type="text"
                                                                                :id="`req_qty-${sIndx + tIndx}`"
                                                                                v-model="t.req_qty"
                                                                                @input="coneConsumption(t, d.qty)"
                                                                                class="form-control text-right bg-white">
                                                                        </td>
                                                                        <td class="text-right">{{
                                                                                parseFloat(t.total_value).toFixed(2)
                                                                        }}</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <div class="form-group text-right">
                                                                <button type="button" class="btn btn-sm btn-danger mr-3"
                                                                    @click="closeTexModal(t, s, orderDeta)">Cancel</button>
                                                                <button type="button" class="btn btn-sm btn-success"
                                                                    @click="confirmTexData(t, s, d, orderDeta)">Confirm</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <a>{{ t.req_qty }}</a>
                                        </td>
                                    </template>
                                    <!-- <td v-if="mIndx == 0" :rowspan="texCountArray.length" class="text-right">
                                        {{ parseFloat(s.total_price).toFixed(4) }}
                                    </td> -->
                                    <td v-if="mIndx == 0" :rowspan="texCountArray.length" class="text-right">
                                        {{ parseFloat(s.total_value).toFixed(2) }}
                                    </td>
                                </tr>

                            </template>
                        </template>
                    </template>
                    <tr class="text-center active">
                        <td>
                            <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title=""
                                data-original-title="Add More" @click="addMoreRow()">
                                <i class="fa fa-plus-square text-primary" style="float:left;font-size:20px;"></i>
                            </a>
                            <b style="float:right;">Total</b>
                        </td>

                        <td class="text-center">
                            <a class="font-weight-bold"
                                :class="parseFloat(garments_qty) > parseFloat(singleBom.garments_qty) ? 'text-danger' : 'text-dark'"
                                data-toggle="tooltip" data-placement="top" title=""
                                data-original-title="Booking Garments Quantity"> {{ parseInt(garments_qty)
                                }}</a>
                        </td>
                        <td></td>
                        <td></td>
                        <td class="text-center" :colspan="singleBom.orderDetails[0].orderPo[0].totalTexCount">
                            <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title=""
                                data-original-title="Total Booking Cone Quantity"> {{
                                        parseInt(orderDeta.orderBom.total_booking_qty)
                                }}</a>
                        </td>

                        <!-- <td class="text-right">
                            <a class="font-weight-bold" :class="parseFloat(orderDeta.orderBom.total_price) < parseFloat(orderDeta.orderBom.total_booking_price) ? 'text-danger' : ' text-dark'" data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Booking Price" > {{ parseFloat(orderDeta.orderBom.total_booking_price).toFixed(4) }}</a>
                        </td> -->
                        <td class="text-right">
                            <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title=""
                                data-original-title="Total Booking Value"> {{
                                        parseFloat(orderDeta.orderBom.total_booking_value).toFixed(2)
                                }}</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class='row'>
            <div class='col-xs-12 col-sm-4 pr0'>
                <div class="form-group has-float-label mb-0">
                    <textarea v-model="singleBom.remarks" id="remarks" class="form-control" rows="2"></textarea>
                    <label for="remarks">Remarks</label>
                </div>
            </div>
            <div class='col-xs-12 col-sm-4 pr0'>
                <div class="form-group has-float-label mb-0">
                    <textarea v-model="singleBom.description" id="remarks" class="form-control" rows="2"></textarea>
                    <label for="remarks">Description</label>
                </div>
            </div>
            <div class='col-xs-12 col-sm-2'>
                <div class="form-group has-float-label has-required mb-0">
                    <input type="date" class="form-control" id="piDate" placeholder=" Shipment Date"
                        v-model="singleBom.shipment_date" required>
                    <label for="piDate"> Shipment Date</label>
                </div>
            </div>
            <div class='col-xs-12 col-sm-2 pr0'>

                <div class="submit-invoice invoice-save-btn pull-right">
                    <button type="button" class="btn btn-outline-success" @click="submitForm()"> <i
                            class="fa fa-save"></i> Save</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "ThreadComponent",
    props: ['singleBom', 'shades', 'thread_brands', 'fields'],
    data() {
        return {
            brand: '',
            texModal: '',
            texCountArray: [0, 1],
            priceFlag: false,
            qtyFlag: false,
            garments_qty: 0,
            po: {},
            samples: [],

        }
    },
    created() {
        setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
        this.singleBom.shipment_date = this.fields.shipment_date;
        this.singleBom.description = this.fields.description;
        this.singleBom.remarks = this.fields.remarks;
        this.totalGarmentsQty();
        this.onLoadTotalCalculation();
        this.onSearchSample('');
        if (this.fields.buyer_id === '68') {
            this.addMoreRow();
        }
    },
    mounted() {
        // console.log(this.singleBom.orderDetails[0].orderPo[0].totalTexCount);
    },
    methods: {
        submitForm() {
            if (this.qtyFlag) {
                $.notify("Booking garments quantity must less than or equal order garments quantity!", 'error');
            } else {
                this.$emit('submitForm', this.singleBom);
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
            if (this.fields.buyer_id === '68') {
                this.po = JSON.parse(JSON.stringify(this.singleBom.orderDetails[0].orderPo[0]));

                Object.values(this.po.additional_shades).forEach((shade) => {
                    shade.total_price = 0;
                    shade.total_booking_qty = 0;
                    shade.total_value = 0;
                    Object.values(shade.tex).forEach((tex) => {
                        tex.req_qty = 0;
                        tex.total_value = 0;
                    });
                });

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
                    shades: this.po.additional_shades,
                    texCount: this.po.texCount,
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
            } else {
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
            }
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

            let first_po_shade_tex = d.shades[0].tex;

            if (d.clr_id) {
                Object.values(texData).forEach((txData) => {
                    // Object.values(first_po_shade_tex).forEach((tex) => {
                    //     if(parseInt(tex.id) === parseInt(txData.id) && parseInt(tex.req_qty) > 0){
                    //         console.log('A');
                    //         txData.brand = tex.brand;
                    //         txData.unit_consumption = tex.unit_consumption ? parseFloat(tex.unit_consumption) : 0;
                    //         let len = parseInt(txData.length);
                    //         let bk_qty = len > 0 ? Math.round((d.qty * txData.unit_consumption) / len) : 0;
                    //         txData.req_qty = bk_qty < 1 && bk_qty > 0 ? 1 : bk_qty;
                    //         txData.total_value = ((txData.req_qty > 0 ? parseFloat(txData.req_qty) : 0) * (txData.price > 0 ? parseFloat(txData.price) : 0)).toFixed(4);
                    //     }else{
                    //          console.log('B');
                    txData.brand = tex.brand;
                    txData.unit_consumption = 0;
                    let len = parseInt(txData.length);
                    let bk_qty = 0;
                    txData.req_qty = 0;
                    txData.total_value = 0;
                    //     }
                    // });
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
        showTexModal(s, dIndx, sIndx, tIndx) {
            this.texModal = '';
            if (s.shade_id) {
                this.texModal = dIndx + '-' + sIndx + '-' + tIndx;
            } else {
                $.notify("Please select shade first!", 'error');
            }
        },
        totalGarmentsQty() {
            let total_garments_qty = 0;
            Object.values(this.singleBom.orderDetails[0].orderPo).forEach((po) => {

                if (parseFloat(po.qty) > 0 && po.color_name && po.checked) {
                    total_garments_qty += parseFloat(po.qty);
                } else {
                    total_garments_qty += 0;
                }
            });
            this.garments_qty = parseFloat(total_garments_qty).toFixed(4);
            if (parseFloat(total_garments_qty) > parseFloat(this.singleBom.garments_qty)) {
                $.notify("Booking garments quantity must less than or equal order garments quantity!", 'error');
                this.qtyFlag = true;
            }
        },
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
                    if (parseFloat(po.qty) > 0 && po.color_name && po.checked) {
                        total_garments_qty += parseFloat(po.qty);
                    } else {
                        total_garments_qty += 0;
                    }
                });
                this.garments_qty = parseFloat(total_garments_qty).toFixed(4);
                orderDeta.orderBom.garments_qty = parseFloat(this.garments_qty).toFixed(4);
                this.qtyFlag = false;
                if (parseFloat(orderDeta.orderBom.garments_qty) > parseFloat(this.singleBom.garments_qty)) {
                    // this.garments_qty -= parseFloat(d.qty).toFixed(4);
                    // orderDeta.orderBom.garments_qty = parseFloat(this.garments_qty).toFixed(4);
                    // d.qty = 0;
                    this.qtyFlag = true;
                    $.notify('Total booking garments quantity must be less than or equal to total order garments quantity!', 'error');
                }
                Object.values(d.shades).forEach((s) => {
                    Object.values(s.tex).forEach((t) => {
                        console.log(`Shade = ${s.shade_id} and text ${t.tex_name} unit consumption ${t.unit_consumption}`);
                        if (parseFloat(t.unit_consumption) > 0 && s.shade_id) {
                            let qty = d.qty > 0 ? d.qty : 0;
                            let len = parseInt(t.length);
                            let bk_qty = Math.round((d.qty * t.unit_consumption) / len);
                            t.req_qty = bk_qty < 1 && bk_qty > 0 ? 1 : bk_qty;
                            t.booking_price = t.length > 0 ? ((t.unit_consumption * (t.price > 0 ? parseFloat(t.price) : 0)) / parseInt(t.length)).toFixed(2) : 0;
                            t.total_value = ((t.req_qty > 0 ? parseFloat(t.req_qty) : 0) * (t.price > 0 ? parseFloat(t.price) : 0)).toFixed(2);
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
                    s.total_price = shade_booking_price ? parseFloat(shade_booking_price).toFixed(2) : 0;
                    s.total_value = shade_total_value ? parseFloat(shade_total_value).toFixed(2) : 0;
                });
                this.onLoadTotalCalculation();



            }
        },
        unitConsumption(t, qty) {
            if (isNaN(t.unit_consumption) || parseFloat(t.unit_consumption) < 0) {
                t.unit_consumption = '';
                $.notify("Booking consumption must be numeric value and greater than 0!", 'error');

            } else {
                let len = parseInt(t.length);
                let cons = t.unit_consumption ? parseFloat(t.unit_consumption) : 0;
                let bk_qty = Math.round((qty * cons) / len);
                t.req_qty = bk_qty < 1 && bk_qty > 0 ? 1 : bk_qty;
                // t.booking_price = t.length > 0 ? ((cons * (t.price > 0 ? parseFloat(t.price) : 0))/parseInt(t.length)).toFixed(4) : 0;
                t.total_value = ((t.req_qty > 0 ? parseFloat(t.req_qty) : 0) * (t.price > 0 ? parseFloat(t.price) : 0)).toFixed(2);
                // console.log(t);
            }

        },
        conePrice(t, qty) {
            if (isNaN(t.price) || parseFloat(t.price) < 0) {
                t.price = '';
                $.notify("Booking cone price must be numeric value and greater than 0!", 'error');

            } else {
                let len = parseInt(t.length);
                let cons = t.unit_consumption ? parseFloat(t.unit_consumption) : 0;
                if (!t.req_qty) {
                    let bk_qty = Math.round((qty * cons) / len);
                    t.req_qty = bk_qty < 1 && bk_qty > 0 ? 1 : bk_qty;
                }

                // t.booking_price = t.length > 0 ? ((cons * (t.price > 0 ? parseFloat(t.price) : 0))/parseInt(t.length)).toFixed(4) : 0;
                t.total_value = ((t.req_qty > 0 ? parseFloat(t.req_qty) : 0) * (t.price > 0 ? parseFloat(t.price) : 0)).toFixed(2);
                // console.log(t);
            }

        },
        coneConsumption(t, qty) {
            if (isNaN(t.req_qty) || parseFloat(t.req_qty) < 0) {
                t.req_qty = '';
                $.notify("Booking cone quantity must be numeric value and greater than 0!", 'error');

            } else {
                let len = parseInt(t.length);
                let cons = t.unit_consumption ? parseFloat(t.unit_consumption) : 0;
                let bk_qty = Math.round((qty * cons) / len);
                // t.req_qty = bk_qty < 1 && bk_qty > 0 ? 1 : bk_qty;
                // t.booking_price = t.length > 0 ? ((cons * (t.price > 0 ? parseFloat(t.price) : 0))/parseInt(t.length)).toFixed(4) : 0;
                t.total_value = ((t.req_qty > 0 ? parseFloat(t.req_qty) : 0) * (t.price > 0 ? parseFloat(t.price) : 0)).toFixed(4);
                // console.log(t);
            }

        },
        closeTexModal(t, s, orderDeta) {

            t.unit_consumption = '';
            t.req_qty = 0;
            t.total_value = 0;
            let shade_booking_price = 0;
            let shade_total_value = 0;
            let total_booking_price = 0;
            let total_item = 0;
            Object.values(s.tex).forEach((tex) => {
                if (parseFloat(tex.unit_consumption) > 0) {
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
            // Object.values(orderDeta.orderPo).forEach((po) => {
            //     Object.values(po.shades).forEach((shade) => {
            //         Object.values(shade.tex).forEach((tex) => {
            //             if(parseFloat(tex.unit_consumption) > 0){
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
                this.texModal = '';
            }, 200);

        },
        confirmTexData(t, s, d, orderDeta) {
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
                        if (parseFloat(tex.unit_consumption) > 0) {
                            // if(parseFloat(tex.booking_price) > 0)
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
                        if (parseFloat(tex.req_qty) > 0) {
                            shade_booking_qty += parseFloat(tex.req_qty);
                        } else {
                            shade_booking_qty += 0;
                        }
                    });

                    s.total_price = shade_booking_price ? parseFloat(shade_booking_price).toFixed(2) : 0;
                    s.total_value = shade_total_value ? parseFloat(shade_total_value).toFixed(2) : 0;
                    // if(parseFloat(t.unit_consumption) !== 0)
                    // {
                    //     this.setSameTexValue(t,d,orderDeta);
                    // }



                    // s.total_booking_qty = shade_booking_qty ? shade_booking_qty : 0;


                    // orderDeta.orderBom.total_booking_price = parseFloat(total_booking_price).toFixed(4);
                    // orderDeta.orderBom.total_booking_qty = parseInt(Math.round(total_booking_qty));
                    // orderDeta.orderBom.total_booking_value = (parseFloat(orderDeta.orderBom.total_booking_price) * parseFloat(orderDeta.orderBom.total_booking_qty)).toFixed(4);
                    // if(parseFloat(total_booking_price) > parseFloat(total_order_price))
                    // {
                    //     this.priceFlag = true;
                    //     $.notify("Order total booking price must be less than or equal to order total price!", 'error');
                    // }else{
                    //     this.priceFlag = false;
                    setTimeout(() => {
                        this.onLoadTotalCalculation();
                        this.texModal = '';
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
            let total_booking_price = 0;
            let total_booking_qty = 0;
            let total_booking_value = 0;
            Object.values(this.singleBom.orderDetails[0].orderPo).forEach((po) => {
                if (po.checked) {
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
                            if (parseFloat(tex.req_qty) > 0) {
                                total_booking_qty += parseFloat(tex.req_qty);
                            } else {
                                total_booking_qty += 0;
                            }
                            if (parseFloat(tex.total_value) > 0) {
                                shade_total_value += parseFloat(tex.total_value);
                            } else {
                                shade_total_value += 0;
                            }
                        });

                        if (parseFloat(shade_total_value) > 0) {
                            shade.total_value = parseFloat(shade_total_value).toFixed(2);
                            total_booking_value += parseFloat(shade_total_value);
                        } else {
                            shade.total_value = 0;
                            total_booking_value += 0;
                        }
                    });
                }

            });
            // this.singleBom.orderDetails[0].orderBom.total_booking_price = parseFloat(total_booking_price).toFixed(4);
            this.singleBom.orderDetails[0].orderBom.total_booking_qty = parseInt(Math.round(total_booking_qty));
            this.singleBom.orderDetails[0].orderBom.total_booking_value = parseFloat(total_booking_value);
            // this.singleBom.orderDetails[0].orderBom.total_booking_value = (parseFloat(this.singleBom.orderDetails[0].orderBom.total_booking_price) * parseInt(this.singleBom.orderDetails[0].orderBom.total_booking_qty)).toFixed(4);
            // if(parseFloat(total_booking_price) > parseFloat(total_order_price))
            // {
            //     this.priceFlag = true;
            //     $.notify("Order total booking price must be less than or equal to order total price!", 'error');
            // }else{
            //     this.priceFlag = false;
            // }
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
                    tex: s.tex,
                    buyer_id: this.fields.buyer_id
                })
                    .then(response => {
                        // console.log(response.data)
                        if (response.data.type === 'success') {
                            texes = response.data.shades;
                            Object.values(s.tex).forEach((tex) => {
                                if (texes.filter((t) => parseInt(t.tex_id) == parseInt(tex.id))[0]) {
                                    s.remarks = texes.filter((t) => parseInt(t.tex_id) == parseInt(tex.id))[0].remarks;
                                    tex.unit_consumption = parseFloat(texes.filter((t) => parseInt(t.tex_id) == parseInt(tex.id))[0].unit_consumption);
                                    tex.brand = texes.filter((t) => parseInt(t.tex_id) == parseInt(tex.id))[0].brand;
                                    let len = parseInt(tex.length);
                                    let bk_qty = len > 0 ? Math.round((d.qty * tex.unit_consumption) / len) : 0;
                                    tex.req_qty = bk_qty < 1 && bk_qty > 0 ? 1 : bk_qty;
                                    tex.total_value = ((tex.req_qty > 0 ? parseFloat(tex.req_qty) : 0) * (tex.price > 0 ? parseFloat(tex.price) : 0)).toFixed(2);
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

        },
        getAdditionalShadeTexPreviousConsumption(d, s) {
            if (this.fields.buyer_id === '68') {
                let texes = [];
                // axios.post('/merch/thread-additional-consumption-data', {
                axios.post('/merch/thread-consumption-data', {
                    clr_id: this.singleBom.orderDetails[0].orderPo[0].clr_id,
                    shade_id: s.shade_id,
                    tex: s.tex,
                    buyer_id: this.fields.buyer_id
                })
                    .then(response => {
                        // console.log(response.data)
                        if (response.data.type === 'success') {
                            texes = response.data.shades;
                            Object.values(s.tex).forEach((tex) => {
                                if (texes.filter((t) => parseInt(t.tex_id) == parseInt(tex.id))[0]) {
                                    s.remarks = texes.filter((t) => parseInt(t.tex_id) == parseInt(tex.id))[0].remarks;
                                    tex.unit_consumption = parseFloat(texes.filter((t) => parseInt(t.tex_id) == parseInt(tex.id))[0].unit_consumption);
                                    tex.brand = texes.filter((t) => parseInt(t.tex_id) == parseInt(tex.id))[0].brand;
                                    let len = parseInt(tex.length);
                                    let bk_qty = len > 0 ? Math.round((d.qty * tex.unit_consumption) / len) : 0;
                                    tex.req_qty = bk_qty < 1 && bk_qty > 0 ? 1 : bk_qty;
                                    tex.total_value = ((tex.req_qty > 0 ? parseFloat(tex.req_qty) : 0) * (tex.price > 0 ? parseFloat(tex.price) : 0)).toFixed(2);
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
                    });
            }
        },
        onSearchSample(search) {
            // loading(true);
            axios
                .get(
                    `/merch/get_sample_list?search_text=${search}`
                )
                .then((response) => {
                    this.samples = Object.values(response.data);
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                })
                .finally(() => {
                    // loading(false);
                });
        },

    }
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
    background-color: yellow;
}
</style>

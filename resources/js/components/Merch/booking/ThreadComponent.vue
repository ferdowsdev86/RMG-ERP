<template>
    <div class="">
        <div class="col-md-12 px-0 mb-5" v-for="(singleBom,index) in singleBoms">
            <div class="row">
                <div class='col-sm-2'>
                    <div class="form-group has-float-label">
                        <input type="text" class="form-control" :id="`order-no-${singleBom.id}-${index}`" :value="singleBom.order_code"
                               placeholder="Order No" autocomplete="off" readonly>
                        <label for="order-no">Order No</label>
                    </div>
                </div>
                <div class='col-sm-2'>
                    <div class="form-group has-float-label">
                        <input type="text" class="form-control" :id="`item-name-${singleBom.id}-${index}`" :value="singleBom.item_name"
                               placeholder="Item Name" readonly>
                        <label for="item-name">Item Name</label>
                    </div>
                </div>

                <div class='col-sm-4'>
                    <div class="form-group has-float-label">
                        <input type="text" class="form-control" :id="`article-${singleBom.id}-${index}`" :value="singleBom.article_name"
                               placeholder="Article" readonly>
                        <label for="article">Article </label>
                    </div>
                </div>
                <div class="col-md-4 color-panel">
                    <v-expansion-panels>
                        <v-expansion-panel>
                            <v-expansion-panel-header
                            >Available
                                Color
                            </v-expansion-panel-header
                            >
                            <v-expansion-panel-content>
                                <div
                                    class="custom-control custom-checkbox custom-checkbox-color-check pl-5"
                                    v-for="color in singleBom.orderDetails[0].orderPo"
                                >
                                    <template v-if="color.clr_id">
                                        <input
                                            type="checkbox"
                                            v-model="color.checked"
                                            @change="availableColorHandeler(singleBom.orderDetails[0].orderPo)"
                                            :id="`available-color-${singleBom.id}-${index}-${color.clr_id}`"
                                            checked="checked"
                                            class="custom-control-input bg-primary sta"
                                        />
                                        <label
                                            :for="`available-color-${singleBom.id}-${index}-${color.clr_id}`"
                                            class="custom-control-label capitalize"
                                        >{{ color.color_name }} | {{ color.remarks }} | {{
                                                color.additional_color
                                            }}</label>
                                    </template>

                                </div>
                            </v-expansion-panel-content>
                        </v-expansion-panel>
                    </v-expansion-panels>
                </div>
            </div>
            <div class='row'>
                <div class="col-md-12 table-responsive">
                    <table class="table table-bordered table-fixed table-head table-quick" :id="`itemList-${singleBom.id}-${index}`">

                        <tbody class="xyz-body" v-for="(orderDeta, k) in singleBom.orderDetails" style="position:relative;">
                        <tr class="active">
                            <td class="sticky-heading table-warning" style="width:200px;">
                                <v-select v-model="singleBom.brand" :options="thread_brands" @open="fetchBrands()" label="name"
                                        :reduce="(brand) => brand.id" @input="setTexBrand(singleBom,orderDeta)"
                                        placeholder="Choose Brand..." :id="`item-thread-brand-${singleBom.id}-${index}-${k}`"
                                        style="width:200px;background:white;">

                                </v-select>
                            </td>
                            <td class="text-center">
                                <a class="font-weight-bold text-primary" data-toggle="tooltip" data-placement="top" title=""
                                data-original-title="Total Garments Quantity"> {{ parseInt(singleBom.garments_qty) }}</a>
                            </td>
                            <td colspan="2">
                                <span class="mx-3 highlight" style="display: block;"><b class="">Prev. Booking Value: </b>{{ parseFloat(orderDeta.orderBom.previous_booking_value).toFixed(2) }}</span>
                                <span><b>Remaining Booking Value: </b>{{ orderDeta.orderBom.remaining_value }}</span>
                            </td>
                            <td class="text-center sticky-heading"
                                :colspan="singleBom.orderDetails[0].orderPo[0].totalTexCount">
                                <a class="font-weight-bold text-primary" data-toggle="tooltip" data-placement="top" title=""
                                data-original-title="Unit Consumption">
                                    {{ (parseFloat(singleBom.consumption) + parseFloat(singleBom.extra_qty)).toFixed(4) }}</a>
                            </td>
                            
                            <td class="text-center sticky-heading"></td>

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
                                    <tr v-for="(m, mIndx) in texCountArray">
                                        <td v-if="sIndx == 0 && mIndx == 0" :rowspan="Object.values(d.shades).length * 2">
                                            <p v-if="d.color_name">
                                                <span v-if="[68,196,197,203].includes(Number(fields.buyer_id))">{{ d.color_name }} | {{ d.remarks }} | {{
                                                        d.additional_color
                                                    }}</span>
                                                <span v-else>{{ d.color_name }}</span>
                                            </p>
                                            <p v-else>
                                                <a data-toggle="tooltip" data-placement="top" title=""
                                                data-original-title="Remove" @click="removeRow(singleBom,index,dIndx)">
                                                    <i class="fa fa-minus-square text-danger"
                                                    style="float:left;font-size:20px;"></i>
                                                </a>
                                            </p>

                                        </td>
                                        <td v-if="sIndx == 0 && mIndx == 0" :rowspan="Object.values(d.shades).length * 2"
                                            class="text-center" :class="d.qty ? 'table-warning' : 'table-danger'">
                                            <input type="text" v-model="d.qty" class="form-control text-center bg-white"
                                                :id="`garment_qty_${dIndx}`" style="width:100px;"
                                                @input="threadGarmentQty(singleBom,d,orderDeta)">
                                        </td>
                                        <td :class="s.shade_id ? 'table-warning' : 'table-danger'" v-if="mIndx == 0"
                                            :rowspan="texCountArray.length"
                                            style="position:relative;padding-left:25px;width:170px;">
                                            <a v-if="parseInt(sIndx) === 0" data-toggle="tooltip" data-placement="top"
                                            title="" data-original-title="Add More Shade"
                                            @click="addMoreShade(singleBom,d)">
                                                <i class="fa fa-plus-circle text-success add-more-icon"></i>
                                            </a>
                                            <a v-if="parseInt(sIndx) !== 0" data-toggle="tooltip" data-placement="top"
                                            title="" data-original-title="Remove" @click="removeShade(d,sIndx)">
                                                <i class="fa fa-minus-circle text-danger add-more-icon"></i>
                                            </a>
                                            <v-select v-model="s.shade_id" :disabled="!d.qty" :options="shades" @open="fetchShades"
                                                    @input="d.clr_id ? getShadeTexPreviousConsumption(singleBom,d,s, orderDeta.orderBom.booked_data) : getAdditionalShadeTexPreviousConsumption(singleBom, index,d,s)"
                                                    label="shade_name" :reduce="shade => shade.id"
                                                    placeholder="Choose Shade..." :id="`item-thread-shade-${singleBom.id}-${index}-${dIndx}`"
                                                    style="width:150px;background:white;">

                                            </v-select>
                                        </td>
                                        <td v-if="mIndx == 0" :rowspan="texCountArray.length">
                                            <input type="text" v-model="s.remarks" class="form-control text-left bg-white"
                                                :id="`remarks_${singleBom.id}-${index}-${k}`" style="width:150px;">
                                        </td>
                                        <template v-if="mIndx == 0">
                                            <template v-for="(t, tIndx) in s.tex">
                                                <td class="text-center tex-head">
                                                    <a data-toggle="tooltip" data-placement="top" title=""
                                                    :data-original-title="`Brand: ${t.brand ? thread_brands.find(tb => parseInt(tb.id) === parseInt(t.brand))?.name : ''}, Length: ${t.length}, Consumption: ${t.unit_consumption ? t.unit_consumption : 0}, Price: ${t.price}, Total Value: ${t.total_value ? t.total_value : 0}`">{{
                                                            t.tex_name
                                                        }}</a>
                                                </td>
                                            </template>
                                        </template>
                                        <template v-if="mIndx == 1">

                                            <td v-for="(t, tIndx) in s.tex"
                                                class="tax-input text-center tooltip-wrapper"
                                                :id="`style-${index}-${k}-${dIndx}-${sIndx}-${tIndx}`"
                                                style="position:relative;cursor:pointer;" :style="(allStockData?.[s.shade_id + '_' + t.id + '_' + t.brand]?.stock_qty ?? 0) > 0 ? { background: '#b7ff81' } : {}">
                                                <!-- <button type="button" hidden=""
                                                        :id="`modal-btn-${index}-${k}-${dIndx}-${sIndx}-${tIndx}`"
                                                        class="btn btn-primary" data-toggle="modal"
                                                        :data-target="`#tax-modal-${index}-${k}-${dIndx}-${sIndx}-${tIndx}`">
                                                </button> -->
                                                <div class="modal fade"
                                                    :id="`tax-modal-${index}-${k}-${dIndx}-${sIndx}-${tIndx}`"
                                                    data-backdrop="static" data-keyboard="false" tabindex="-1"
                                                    :aria-labelledby="`staticBackdropLabel-${index}-${k}-${dIndx}-${sIndx}-${tIndx}`" aria-hidden="true">
                                                    <div class="modal-dialog" style="min-width: 85%">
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
                                                                                    style="width:170px;">
                                                                                    Consumption <br>(Meter)
                                                                                </td>
                                                                                <td class="text-center">Unit Price</td>
                                                                                <td class="text-center"
                                                                                    style="width:115px;">
                                                                                    Required Quantity (Cone)
                                                                                </td>
                                                                                <td class="text-center"
                                                                                    style="width:100px;">
                                                                                    Booked Quantity
                                                                                </td>
                                                                                <td class="text-center"
                                                                                    style="width:100px;">
                                                                                    Stock Available Qty
                                                                                </td>
                                                                                <td class="text-center"
                                                                                    style="width:100px;">
                                                                                    Stock Order No
                                                                                </td>
                                                                                <td class="text-center"
                                                                                    style="width:100px;">
                                                                                    Stock Adjusted Qty
                                                                                </td>
                                                                                <td class="text-center"
                                                                                    style="width:100px;">
                                                                                    Actual Booking Qty
                                                                                </td>
                                                                                <td class="text-center"
                                                                                    style="width:100px;">Total
                                                                                    Value
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="text-center"
                                                                                    :class="t.brand ? 'table-warning' : 'table-danger'">
                                                                                    <v-select v-model="t.brand" style="width: 150px;"
                                                                                            :options="thread_brands"  @open="fetchBrands(d,s,t)"
                                                                                            @input="fetchTexStockData(d,s,t)"
                                                                                            label="name"
                                                                                            :reduce="(_brand) => _brand.id"
                                                                                            placeholder="Choose Brand..."
                                                                                            :id="`item-thread-brand-${singleBom.id}-${index}-${tIndx}`"
                                                                                            class="bg-white">

                                                                                    </v-select>
                                                                                </td>
                                                                                <td class="text-center">{{ t.length }}</td>
                                                                                <td class="text-center"
                                                                                    :class="t.unit_consumption ? 'table-warning' : 'table-danger'">
                                                                                    <input type="text"
                                                                                        :id="`unit_consumption-${sIndx+tIndx}`"
                                                                                        v-model="t.unit_consumption"
                                                                                        @input="unitConsumption(singleBom,t,d.qty)"
                                                                                        class="form-control text-right bg-white">
                                                                                </td>
                                                                                <td class="text-right"
                                                                                    :class="t.price ? 'table-warning' : 'table-danger'">
                                                                                    <input type="text"
                                                                                        :id="`price-${sIndx+tIndx}`"
                                                                                        v-model="t.price"
                                                                                        @input="conePrice(singleBom,t,d.qty)"
                                                                                        class="form-control text-right bg-white">
                                                                                </td>
                                                                                <td class="text-right"
                                                                                    :class="t.booking_req_qty ? 'table-warning' : 'table-danger'">
                                                                                    <!-- <input type="text"
                                                                                        :id="`booking_req_qty-${sIndx+tIndx}`"
                                                                                        v-model="t.booking_req_qty"
                                                                                        @input="coneConsumption(singleBom,t,d.qty)" readonly
                                                                                        class="form-control text-right bg-white"> -->
                                                                                        {{ t.booking_req_qty }}
                                                                                </td>
                                                                                <td class="text-right"> {{ t.booked_qty }}</td>
                                                                                <td class="text-center">{{t.stock_qty}}</td>
                                                                                <td class="text-center">{{ t.stock_data.length > 0 ? t.stock_data.map(st => st.order_code).join(', ') : null}}</td>
                                                                                <td class="text-center">
                                                                                    <input type="text"
                                                                                        :id="`stock_booking_qty-${sIndx+tIndx}`"
                                                                                        v-model="t.stock_booking_qty"
                                                                                        @input="stockBookingQty(singleBom,s,t,d.qty)"
                                                                                        class="form-control text-right bg-white">
                                                                                </td>
                                                                                <td class="text-right"
                                                                                    :class="t.req_qty ? 'table-warning' : 'table-danger'">
                                                                                    <input type="text"
                                                                                        :id="`req_qty-${sIndx+tIndx}`"
                                                                                        v-model="t.req_qty"
                                                                                        @input="coneValue(singleBom,t,d.qty)"
                                                                                        class="form-control text-right bg-white">
                                                                                </td>
                                                                                <td class="text-right">
                                                                                    {{
                                                                                        parseFloat(t.total_value).toFixed(2)
                                                                                    }}
                                                                                </td>
                                                                            </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="form-group text-right">
                                                                            <button type="button"
                                                                                    class="btn btn-sm btn-danger mr-3"
                                                                                    @click="closeTexModal(t,s,orderDeta)">
                                                                                Cancel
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
                                                @click="showTexModal(d,s,t,index,k,dIndx,sIndx,tIndx)">{{ t.req_qty }} <span v-if="parseInt(t.stock_booking_qty) > 0" class="text-success" title="Stock Booking Qty">({{t.stock_booking_qty}})</span></a>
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
                                data-original-title="Add More" @click="addMoreRow(singleBom,index)">
                                    <i class="fa fa-plus-square text-primary" style="float:left;font-size:20px;"></i>
                                </a>
                                <b style="float:right;">Total</b>
                            </td>

                            <td class="text-center">
                                <a class="font-weight-bold"
                                :class="parseFloat(singleBom.total_garments_qty) > parseFloat(singleBom.garments_qty) ? 'text-danger' : 'text-dark'"
                                data-toggle="tooltip" data-placement="top" title=""
                                data-original-title="Booking Garments Quantity">
                                    {{ parseInt(singleBom.total_garments_qty) }}</a>
                            </td>
                            <td></td>
                            <td></td>
                            <td class="text-center" :colspan="singleBom.orderDetails[0].orderPo[0].totalTexCount">
                                <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title=""
                                data-original-title="Total Booking Cone Quantity">
                                    {{ parseInt(orderDeta.orderBom.total_booking_qty) }}</a>
                            </td>

                            <!-- <td class="text-right">
                                <a class="font-weight-bold" :class="parseFloat(orderDeta.orderBom.total_price) < parseFloat(orderDeta.orderBom.total_booking_price) ? 'text-danger' : ' text-dark'" data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Booking Price" > {{ parseFloat(orderDeta.orderBom.total_booking_price).toFixed(4) }}</a>
                            </td> -->
                            <td class="text-right">
                                <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title=""
                                data-original-title="Total Booking Value">
                                    {{ parseFloat(orderDeta.orderBom.total_booking_value).toFixed(2) }}</a>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="row py-5">
            <div class="col-xs-12 col-sm-2 pr0">
                <div class="form-group has-float-label mb-0">
                    <textarea v-model="bookingInfo.remarks" id="remarks" class="form-control" rows="1"></textarea>
                    <label for="remarks">Remarks</label>
                </div>
            </div>
            <div class="col-xs-12 col-sm-2">
                <div class="form-group has-float-label has-required mb-0">
                    <input type="number" class="form-control" id="total-garment-qty" placeholder=" Total Garment Qty"
                           :value="totalGarmentQty" readonly/>
                    <label for="total-garment-qty"> Total Garment Qty</label>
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
                    <input type="date" class="form-control" id="piDate" placeholder="Shipment Date"
                           v-model="bookingInfo.shipment_date" required/>
                    <label for="piDate"> Shipment Date</label>
                </div>
            </div>
            <div class="col-sm-2">
                <div class="form-group has-float-label has-required mb-0">
                    <v-select v-model="bookingInfo.notify_unit_id" :options="$parent.attributes.unit" label="hr_unit_short_name"
                     :reduce="hr_unit_short_name=>hr_unit_short_name.hr_unit_id" placeholder="Choose Unit..." id="notify_unit_id">
                        <template slot="option.hr_unit_id" slot-scope="option">
                            <div style="display: flex; align-items: baseline">
                            <p>{{ option.hr_unit_short_name }}</p>
                            </div>
                        </template>
                    </v-select>
                    <label for="notify_unit_id">Notify Unit </label>
                </div>
            </div>
            <div class='col-sm-3 pt-3' v-if="typeof fields.supplier_type != 'undefined' && fields.supplier_type == 'Local'">
                <div class="custom-control custom-checkbox custom-control-inline move-checkbox" >
                    <input type="checkbox" class="custom-control-input" id="auto-pi-create" v-model="fields.auto_pi">
                    <label class="custom-control-label control-labelbox text-red" for="auto-pi-create" style="padding-left:22px;">Generate auto PI & send to store</label>
                </div>
            </div>
            <div class="pr0" :class="typeof fields.supplier_type != 'undefined' && fields.supplier_type == 'Local'?'col-sm-9 pull-right':'col-sm-2'">
                <div class="submit-invoice invoice-save-btn pull-right">
                    <button type="button" class="btn btn-outline-success" @click="submitForm()"><i
                        class="fa fa-save"></i> Save
                    </button>
                </div>
            </div>
        </div>

        <div id="splTrack-modal" v-if="showStock" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
              class="modal fade show" style="
                  display: block;
                  padding-left: 0px;
                  background: rgba(0, 0, 0, 0.5);
                  overflow: scroll;
              " aria-modal="true">
              <div role="document" class="modal-dialog modal-xl" style="width: 1050px !important;margin: 150px auto;  left: 0;">
                  <div class="modal-content" style="height: auto !important;">
                     <div class="modal-header d-flex justify-content-start">
                        <a class="view prev_btn-job" @click="showStock = false" data-toggle="tooltip" data-dismiss="modal"
                            data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                            Stock List
                        </h5>
                    </div>
                    <div class="modal-body" style="padding-top: 0;height:400px;overflow:scroll;">
                        <table class="table table-bordered table-sm table-head w-100">
                            <thead>
                                <tr class="text-center">
                                    <th class="bg-primary text-white">Sl</th>
                                    <th class="bg-primary text-white">Shade</th>
                                    <th class="bg-primary text-white">Brand</th>
                                    <th class="bg-primary text-white">Tex</th>
                                    <th class="bg-primary text-white">Length</th>
                                    <th class="bg-primary text-white">Type</th>
                                    <th class="bg-primary text-white">UOM</th>
                                    <th class="bg-primary text-white">Stock</th>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td><input type="text" v-model="search_params.shade_name" class="form-control" /></td>
                                    <td><input type="text" v-model="search_params.brand_name" class="form-control" /></td>
                                    <td><input type="text" v-model="search_params.tex_name" class="form-control" /></td>
                                    <td><input type="text" v-model="search_params.length" class="form-control" /></td>
                                    <td><input type="text" v-model="search_params.tex_type" class="form-control" /></td>
                                    <td class="text-right"><button type="button" class="btn btn-sm btn-danger" @click="resetSearch()"><i class="fa fa-undo"></i></button></td>
                                    <td class="text-right font-weight-bold"><b>{{ stockList.reduce((total,{stock_qty}) => parseFloat(total)+parseFloat(stock_qty||0),0) }}</b></td>
                                </tr>
                            </thead>
                            <tbody>
                                 <template v-if="stockList.length > 0">
                                    <tr v-for="(stock,i) in stockList" :key="i">
                                        <td class="text-center">{{ i+1 }}</td>
                                        <td class="text-center">{{ stock.shade_name }}</td>
                                        <td class="text-center">{{ stock.brand_name }}</td>
                                        <td class="text-center">{{ stock.tex_name }}</td>
                                        <td class="text-center">{{ stock.length }}M</td>
                                        <td class="text-center">{{ stock.tex_type }}</td>
                                        <td class="text-center">CONE</td>
                                        <td class="text-center">{{ stock.stock_qty }}</td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
import axios from 'axios';

export default {
    name: "ThreadComponent",
    props: ['singleBoms', 'shades', 'thread_brands', 'fields'],
    data() {
        return {
            brand: '',
            texCountArray: [0, 1],
            priceFlag: false,
            qtyFlag: false,
            showStock:false,
            garments_qty: 0,
            bookingInfo: {},
            totalGarmentQty: 0,
            final_total_booking_value: null,
            gstar_range:[
                {min:1,max:500,pct:0.35},
                {min:501,max:1000,pct:0.25},
                {min:1001,max:2000,pct:0.22},
                {min:2001,max:3000,pct:0.20},
                {min:3001,max:5000,pct:0.18},
                {min:5001,max:null,pct:0.18},
            ],
            alert_msg:null,
            alert_flag:false,
            max_allowed_pct:0.15,
            allStockData:[],
            search_params:{
                shade_name:null,
                tex_name:null,
                brand_name:null,
                tex_type:null,
                length:null
            },
        }
    },
    created() {
        this.fetchAllStockData();
        setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
        this.bookingInfo.shipment_date = this.fields.shipment_date;
        this.bookingInfo.remarks = this.fields.remarks;

        
        this.onLoadTotalCalculation();
        if ([68,196,197,203].includes(Number(this.fields.buyer_id))) {
            console.log('ok');
            
            this.singleBoms.forEach((singleBom, index) => this.addMoreRow(singleBom, index, true))
        }
        
    },
    mounted() {

    },
    methods: {
        resetSearch()
        {
            this. search_params = {
                shade_name:null,
                tex_name:null,
                brand_name:null,
                tex_type:null,
                length:null
            };
        },
        async fetchShades()
        {
            await
            axios.post('/merch/thread-library-data',{supplier_id:this.fields.booking_supplier_id,buyer_id:this.fields.buyer_id})
            .then(response => {
                const shade_list = Array.isArray(response.data.shades) ? response.data.shades : [];
                const existingShadeIds = new Set(this.shades.map(shade => shade.id));
                this.shades.push(...shade_list.filter(shade => !existingShadeIds.has(shade.id)));
            })
            .catch(error => {
                console.error('Error fetching library data:', error);
            });
        },
        async fetchBrands(d,s,t)
        {
            await
            axios.post('/merch/thread-library-data',{supplier_id:this.fields.booking_supplier_id,buyer_id:this.fields.buyer_id})
            .then(response => {
                const brand_list = Array.isArray(response.data.thread_brands) ? response.data.thread_brands : [];
                const existingBrandIds = new Set(this.thread_brands.map(brand => brand.id));
                this.thread_brands.push(...brand_list.filter(brand => !existingBrandIds.has(brand.id)));
            })
            .catch(error => {
                console.error('Error fetching library data:', error);
            });
        },
        async fetchLibraryData()
        {
            this.$parent.btnReloader = true;
            await
            axios.post('/merch/thread-library-data',{supplier_id:this.fields.booking_supplier_id,buyer_id:this.fields.buyer_id})
            .then(response => {
                const shade_list = Array.isArray(response.data.shades) ? response.data.shades : [];
                const existingShadeIds = new Set(this.shades.map(shade => shade.id));
                this.shades.push(...shade_list.filter(shade => !existingShadeIds.has(shade.id)));

                const brand_list = Array.isArray(response.data.thread_brands) ? response.data.thread_brands : [];
                const existingBrandIds = new Set(this.thread_brands.map(brand => brand.id));
                this.thread_brands.push(...brand_list.filter(brand => !existingBrandIds.has(brand.id)));

                const texes = response.data.texes || {};
                this.singleBoms.forEach(singleBom => {
                    const texCategory = singleBom.item_name === 'Thread' ? 'Thread' : 'D-CORE';
                    const texList = texes[texCategory] || [];
                    singleBom.orderDetails.forEach(orderDetail => {
                        orderDetail.orderPo.forEach(po => {
                            po.shades.forEach(shade => {
                                const existingTexIds = new Set(shade.tex.map(tex => tex.id));
                                shade.tex.push(...texList.filter(tex => !existingTexIds.has(tex.id)));
                            });
                            const existingTexCountsIds = new Set(po.texCount.map(tex => tex.id));
                            po.texCount.push(...texList.filter(tex => !existingTexCountsIds.has(tex.id)));
                            po.totalTexCount = po.shades[0].tex.length;
                        });

                    });
                });
                this.$parent.btnReloader = false;
            })
            .catch(error => {
                console.error('Error fetching library data:', error);
            });
        },
        submitForm() {
            if (this.qtyFlag) {
                $.notify("Booking garments quantity must less than or equal order garments quantity!", 'error');
            } else {
                let flag = 0;
                if(flag === 0){
                    if(typeof this.fields.auto_pi != 'undefined' && this.fields.auto_pi != '' && this.fields.auto_pi === true){
                        if (confirm("Are you sure you want to create auto PI?")) {
                            flag = 0;
                        }else{
                            flag = 1;
                        }
                    }
                }

                if(!this.bookingInfo.notify_unit_id)
                {
                    $.notify("Please seelct notify unit", 'error');
                    flag = 1;
                }

                this.singleBoms.forEach(singleBom => {
                    singleBom.orderDetails.forEach(orderDetail => {
                        orderDetail.orderPo.forEach(po => {
                            let avg_price = 0;
                            let total_tex = 0;
                            this.alert_flag = false;
                            this.alert_msg = null;
                            Object.values(po.shades).forEach(shade => {
                                Object.values(shade.tex).forEach(t => {
                                    if(parseFloat(t.price) > 0 && parseFloat(t.req_qty) > 0)
                                    {
                                        let price = 0;
                                        if(singleBom.uom === 'Cone')
                                        {
                                            price = t.price;
                                        }else if(singleBom.uom === 'Meter')
                                        {
                                            price = parseFloat(t.price)/parseInt(t.length);
                                        }else{
                                            price = (parseFloat(t.price)/parseInt(t.length)) * parseFloat(t.unit_consumption||0);
                                        }
                                        avg_price += parseFloat(price);
                                        total_tex++;
                                    }
                                });
                            });
                            if(avg_price > 0 && total_tex > 0)
                            {
                                avg_price = parseFloat(avg_price/total_tex).toFixed(2);
                                const max_allowed_price = (parseFloat(singleBom.precost_unit_price) + (parseFloat(singleBom.precost_unit_price) * parseFloat(this.max_allowed_pct))).toFixed(2);
                                this.alert_flag = parseFloat(avg_price) > parseFloat(max_allowed_price) ? true : false;
                                this.alert_msg = this.alert_flag ? `This ${singleBom.order_code} Costing UOM is ${singleBom.uom}, which might be incorrect. This is because the costing average unit price is ${singleBom.precost_unit_price}, while the current average price is ${parseFloat(avg_price)}. The maximum allowed average price is ${max_allowed_price}, and it should not exceed this limit.` : null;
                            }
                            if(this.alert_flag)
                            {
                                $.notify(this.alert_msg,'error');
                                flag = 1;
                            }
                        });
                    });
                });

                if(flag === 0){
                    this.bookingInfo.totalBookingQty = this.totalBookingQty;
                    this.bookingInfo.totalBookingRequireQty = this.totalBookingRequireQty;
                    this.bookingInfo.totalBookingValue = this.final_total_booking_value;
                    this.bookingInfo.singleBoms = this.singleBoms;
                    this.bookingInfo.zipper_uom = this.fields.zipper_uom;
                    this.$emit("submitForm", this.bookingInfo);
                }

            }

        },
        setTexBrand(singleBom, orderDeta) {
            Object.values(orderDeta.orderPo).forEach((po) => {
                Object.values(po.shades).forEach((shade) => {
                    Object.values(shade.tex).forEach((tex) => {
                        tex.brand = singleBom.brand;
                    });
                });
            });
        },
        addMoreRow(singleBom, index, oldValue = false) {

            const orderDetails = singleBom.orderDetails[0];
            const orderPos = orderDetails.orderPo;
            let orderPo = {}

            if ([68,196,197,203].includes(Number(this.fields.buyer_id))) {
                if (oldValue) {
                    for (let inx = 0; inx < orderPos.length; inx++) {
                        if (orderPos[inx].additional_shades && orderPos[inx].additional_shades[0]?.shade_id && orderPos[inx].checked) {
                            orderPo = JSON.parse(JSON.stringify(orderPos[inx]));
                            break;
                        }
                    }
                    if (Object.keys(orderPo).length) {
                        Object.values(orderPo.additional_shades).forEach((shade) => {
                            shade.total_price = 0;
                            shade.total_booking_qty = 0;
                            shade.total_value = 0;
                            Object.values(shade.tex).forEach((tex) => {
                                tex.stock_data = [];
                                tex.stock_qty = 0;
                                tex.stock_booking_qty = 0;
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
                            shades: orderPo.additional_shades,
                            texCount: orderPo.texCount,
                            totalTexCount: orderPo.totalTexCount,
                            booking_consumption: 0,
                            booking_unit_price: 0,
                            variation_unit_price: 0,
                            booking_value: 0,
                            total_booking_price: 0,
                            checked: true,
                        };
                        orderDetails.orderPo.push(new_row)
                    }
                } else {
                    orderPo = JSON.parse(JSON.stringify(orderDetails.orderPo[0]));
                    for (let inx = 0; inx < orderPos.length; inx++) {
                        if (orderPos[inx].shades && orderPos[inx].shades[0].shade_id && orderPos[inx].checked) {
                            orderPo = JSON.parse(JSON.stringify(orderPos[inx]));
                            break;
                        }
                    }
                    Object.values(orderPo.shades).forEach((shade) => {
                        shade.total_price = 0;
                        shade.total_booking_qty = 0;
                        shade.total_value = 0;
                        Object.values(shade.tex).forEach((tex) => {
                            tex.stock_data = [];
                            tex.stock_qty = 0;
                            tex.stock_booking_qty = 0;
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
                        shades: orderPo.shades,
                        texCount: orderPo.texCount,
                        totalTexCount: orderPo.totalTexCount,
                        booking_consumption: 0,
                        booking_unit_price: 0,
                        variation_unit_price: 0,
                        booking_value: 0,
                        total_booking_price: 0,
                        checked: true,
                    };
                    orderDetails.orderPo.push(new_row);
                }
                setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
            } else {
                orderPo = JSON.parse(JSON.stringify(orderDetails.orderPo[0]));

                const texCount = orderPo.texCount;
                let texData = JSON.parse(JSON.stringify(texCount));
                Object.values(texData).forEach((t) => {
                    t.brand = singleBom.brand;
                    t.unit_consumption = 0;
                    t.req_qty = 0;
                    t.total_value = 0;
                    t.stock_data = [];
                    t.stock_qty = 0;
                    t.stock_booking_qty = 0;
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
                    totalTexCount: orderPo.totalTexCount,
                    booking_consumption: 0,
                    booking_unit_price: 0,
                    variation_unit_price: 0,
                    booking_value: 0,
                    total_booking_price: 0,
                    checked: true,
                };
                orderDetails.orderPo.push(new_row);
                setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
            }
        },
        removeRow(singleBom, singleBomIndex, index) {
            singleBom.orderDetails[singleBomIndex].orderPo.splice(index, 1);
            this.onLoadTotalCalculation();
            $('.tooltip').remove();
        },
        addMoreShade(singleBom, d) {

            Object.values(d.texCount).forEach((tex) => {
                tex.brand = singleBom.brand;
            });
            const texCount = d.texCount;
            let tex = JSON.parse(JSON.stringify(texCount));

            let texData = tex;

            let first_po_shade_tex = d.shades[0].tex;

            if (d.clr_id) {
                Object.values(texData).forEach((txData) => {
                    txData.brand = tex.brand;
                    txData.unit_consumption = 0;
                    let len = parseInt(txData.length);
                    let bk_qty = 0;
                    txData.req_qty = 0;
                    txData.total_value = 0;
                    txData.stock_data = [];
                    txData.stock_qty = 0;
                    txData.stock_booking_qty = 0;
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
        showTexModal(d,s,t, bomIndx, odIndx, dIndx, sIndx, tIndx) {
            this.alert_flag = false;
            this.alert_msg = null;
            if (s.shade_id) {
                axios.get(`/merch/thread-tex-data/${s.tex[tIndx].id}`)
                .then(response => {
                    s.tex[tIndx].tex_name = response.data.tex_name;
                    s.tex[tIndx].length = response.data.length;
                    // s.tex[tIndx].price = response.data.price;
                    this.fetchTexStockData(d,s,t);
                    $(`#tax-modal-${bomIndx}-${odIndx}-${dIndx}-${sIndx}-${tIndx}`).appendTo("body").modal('show');
                    $('.tax-input').removeClass('bg-yellow');
                    $(`#style-${bomIndx}-${odIndx}-${dIndx}-${sIndx}-${tIndx}`).addClass('bg-yellow');
                })
                .catch(error => {
                    console.error('Error fetching tex data:', error);
                });

            } else {
                $.notify("Please select shade first!", 'error');
                $('.modal-close').click()
            }
        },

        async fetchTexStockData(d,s,t)
        {
            if(s.shade_id && t.id && t.brand)
            {
                const key = `${s.shade_id}_${t.id}_${t.brand}`;
                if(this.allStockData[key])
                {
                    const stock = this.allStockData[key];
                    const stock_qty = parseFloat(stock.stock_qty || 0);
                    const used_qty = parseFloat(stock.used_qty || 0);
                    const stock_booking_qty = parseFloat(t.stock_booking_qty||0);
                    t.stock_qty = parseFloat(stock_qty - used_qty + stock_booking_qty);
                    t.stock_data = stock.stock_data;
                }
            }
        },

        async fetchAllStockData()
        {
            this.allStockData = [];
            await axios.post(`/merch/thread-details-stock-data`,{
                        buyer_id: this.fields.buyer_id,
                        unit_id: this.fields.unit_id,
                        booking_supplier_id: this.fields.booking_supplier_id
                    })
                    .then(response => {
                        this.allStockData = response.data;
                    })
                    .catch(error => {
                        console.error('Error fetching tex data:', error);
                    });
        },

        threadGarmentQty(singleBom, d, orderDeta) {
            if (isNaN(d.qty) || parseFloat(d.qty) < 0) {
                d.qty = 0;
                $.notify("Garment quantity must be numeric value and greater than 0!", 'error');

            } else {
                let shade_booking_price = 0;
                let shade_total_value = 0;
                let total_order_price = orderDeta.orderBom.total_price;
                let total_booking_price = 0;
                let total_booking_qty = 0;

                Object.values(d.shades).forEach((s) => {
                    Object.values(s.tex).forEach((t) => {
                        if (parseFloat(t.unit_consumption) > 0 && s.shade_id) {
                            let qty = d.qty > 0 ? d.qty : 0;
                            let len = parseInt(t.length);
                            let bk_qty = (d.qty * t.unit_consumption) / len;
                            t.booking_req_qty = bk_qty < 1 && bk_qty > 0 ? 1 : Math.round(bk_qty);
                            t.req_qty = bk_qty < 1 && bk_qty > 0 ? 1 : Math.round(bk_qty);

                            t.booking_price = t.length > 0 ? ((t.unit_consumption * (t.price > 0 ? parseFloat(t.price) : 0)) / parseInt(t.length)).toFixed(2) : 0;
                            t.total_value = ((t.req_qty > 0 ? parseFloat(t.req_qty) : 0) * (t.price > 0 ? parseFloat(t.price) : 0)).toFixed(2);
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
        calculateGapPercentage(value1, value2) {
            const largerValue = Math.max(value1, value2);
            const smallerValue = Math.min(value1, value2);
            if (largerValue === 0) {
                return 0;
            }
            const gapPercentage = ((largerValue - smallerValue) / largerValue) * 100;
            return gapPercentage;
        },
        priceAlert(singleBom)
        {
            this.alert_flag = false;
            this.alert_msg = null;
            let avg_price = 0;
            let total_tex = 0;
            singleBom.orderDetails.forEach(orderDetail => {
                orderDetail.orderPo.forEach(po => {
                    Object.values(po.shades).forEach(shade => {
                        Object.values(shade.tex).forEach(t => {
                            if(parseFloat(t.price) > 0 && parseFloat(t.req_qty) > 0)
                            {
                                let price = 0;
                                if(singleBom.uom === 'Cone')
                                {
                                    price = t.price;
                                }else if(singleBom.uom === 'Meter')
                                {
                                    price = parseFloat(t.price)/parseInt(t.length);
                                }else{
                                    price = (parseFloat(t.price)/parseInt(t.length)) * parseFloat(t.unit_consumption||0);
                                }
                                avg_price += parseFloat(price);
                                total_tex++;
                            }
                        });
                    });
                    if(avg_price > 0 && total_tex > 0)
                    {
                        avg_price = parseFloat(avg_price/total_tex).toFixed(2);
                        const max_allowed_price = (parseFloat(singleBom.precost_unit_price) + (parseFloat(singleBom.precost_unit_price) * parseFloat(this.max_allowed_pct))).toFixed(2);
                        this.alert_flag = parseFloat(avg_price) > parseFloat(max_allowed_price) ? true : false;
                        this.alert_msg = this.alert_flag ? `The Costing UOM is ${singleBom.uom}, which might be incorrect. This is because the costing average unit price is ${singleBom.precost_unit_price}, while the current average price is ${parseFloat(avg_price)}. The maximum allowed average price is ${max_allowed_price}, and it should not exceed this limit.` : null;
                    }

                });
            });
        },
        unitConsumption(singleBom,t, qty) {
            if (isNaN(t.unit_consumption) || parseFloat(t.unit_consumption) < 0) {
                t.unit_consumption = '';
                $.notify("Booking consumption must be numeric value and greater than 0!", 'error');
            } else {
                let len = parseInt(t.length);
                let cons = t.unit_consumption ? parseFloat(t.unit_consumption) : 0;
                this.alert_flag = false;
                this.alert_msg = null;
                if(parseFloat(t.price) > 0)
                {
                   this.priceAlert(singleBom);
                }

                if (this.fields.buyer_id === '49') {
                    qty = parseFloat(qty) + 100;
                    const pct = this.gstar_range.find(r => qty >= r.min && (r.max === null || qty <= r.max))?.pct || 0;
                    qty = Math.round(parseFloat(qty) + (parseFloat(qty) * parseFloat(pct)));
                }
                let bk_qty = (parseFloat(qty) * parseFloat(cons)) / parseFloat(len);
                t.booking_req_qty = bk_qty > 0 && bk_qty < 1 ? 1 : Math.round(bk_qty);
                t.req_qty = bk_qty > 0 && bk_qty < 1 ? 1 : Math.round(bk_qty);
                t.req_qty = Math.max(0, parseFloat(t.req_qty || 0) - parseFloat(t.booked_qty || 0));
                t.total_value = ((t.req_qty > 0 ? parseFloat(t.req_qty) : 0) * (t.price > 0 ? parseFloat(t.price) : 0)).toFixed(2);
            }

        },
        conePrice(singleBom,t, qty) {
            if (isNaN(t.price) || parseFloat(t.price) < 0) {
                t.price = '';
                $.notify("Booking cone price must be numeric value and greater than 0!", 'error');

            } else {
                let len = parseInt(t.length);
                let cons = t.unit_consumption ? parseFloat(t.unit_consumption) : 0;
                this.alert_flag = false;
                this.alert_msg = null;
                if(parseFloat(t.price) > 0)
                {
                    this.priceAlert(singleBom);
                }
                if (!t.req_qty) {
                    if (this.fields.buyer_id === '49') {
                        qty = parseFloat(qty) + 100;
                        const pct = this.gstar_range.find(r => qty >= r.min && (r.max === null || qty <= r.max))?.pct || 0;
                        qty = Math.round(parseFloat(qty) + (parseFloat(qty) * parseFloat(pct)));
                    }
                    let bk_qty = (parseFloat(qty) * parseFloat(cons)) / parseFloat(len);
                    t.req_qty = Math.max(0, parseFloat(bk_qty || 0) - parseFloat(t.booked_qty || 0));
                    t.booking_req_qty = bk_qty < 1 && bk_qty > 0 ? 1 : Math.round(bk_qty);
                }

               t.total_value = ((t.req_qty > 0 ? parseFloat(t.req_qty) : 0) * (t.price > 0 ? parseFloat(t.price) : 0)).toFixed(2);
            }

        },
        coneConsumption(singleBom,t, qty) {
            if(parseFloat(t.price) > 0)
            {
                this.priceAlert(singleBom);
            }
            t.total_value = (parseFloat(t.req_qty||0) * parseFloat(t.price)).toFixed(2);
        },
        coneValue(singleBom,t, qty)
        {
            t.total_value = (parseFloat(t.req_qty||0) * parseFloat(t.price)).toFixed(2);
        },
        stockBookingQty(singleBom,s,t,qty)
        {
            if(parseFloat(t.stock_booking_qty||0) > parseFloat(t.stock_qty))
            {
                t.stock_booking_qty = t.stock_qty;
                $.notify('Stock booking quantity cannot exceed the available stock quantity','error');
            }
            if(parseFloat(t.stock_booking_qty) > parseFloat(t.booking_req_qty))
            {
                t.req_qty = 0;
            }else{
                t.req_qty = parseFloat(t.booking_req_qty) - parseFloat(t.booked_qty || 0) - parseFloat(t.stock_booking_qty);
            }
            t.total_value = (parseFloat(t.req_qty||0) * parseFloat(t.price)).toFixed(2);
        },
        updateStock()
        {
            Object.keys(this.allStockData).forEach(key => {
                this.allStockData[key].used_qty = 0;
            });
            this.singleBoms.map((singleBom, index) => {
                Object.values(singleBom.orderDetails[0].orderPo).forEach((po) => {
                    Object.values(po.shades).forEach((s) => {
                        Object.values(s.tex).forEach((t) => {
                            const key = `${s.shade_id}_${t.id}_${t.brand}`;
                            if (this.allStockData[key]) {
                                const bookingQty = parseFloat(t.stock_booking_qty || 0);
                                this.allStockData[key].used_qty = (parseFloat(this.allStockData[key].used_qty || 0) + bookingQty) || 0;
                            }
                        });
                    });
                });
            });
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
                $('.tax-input').removeClass('bg-yellow')
                $('.modal-close').click()
                // this.texModal = ''
            }, 200);

        },
        confirmTexData(singleBom,t, s, d, orderDeta) {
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
                    this.updateStock();
                    setTimeout(() => {
                        this.onLoadTotalCalculation();
                        $('.modal-close').click();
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
                        if ( parseInt(po.qty) > 0 && po.color_name) {
                            total_garments_qty +=  parseInt(po.qty);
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
                                if (parseFloat(tex.req_qty) > 0) {
                                    total_booking_qty += parseInt(tex.req_qty);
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
                if (parseFloat(total_garments_qty) > parseFloat(singleBom.garments_qty)) {
                    $.notify("Booking garments quantity must less than or equal order garments quantity!", 'error');
                } else {
                    singleBom.total_garments_qty = total_garments_qty;
                }
                // this.singleBom.orderDetails[0].orderBom.total_booking_price = parseFloat(total_booking_price).toFixed(4);
                singleBom.orderDetails[0].orderBom.total_booking_qty = parseInt(Math.round(total_booking_qty));
                singleBom.orderDetails[0].orderBom.total_booking_value = parseFloat(total_booking_value);
                this.totalGarmentQty += parseInt(singleBom.total_garments_qty)
                // this.singleBom.orderDetails[0].orderBom.total_booking_value = (parseFloat(this.singleBom.orderDetails[0].orderBom.total_booking_price) * parseInt(this.singleBom.orderDetails[0].orderBom.total_booking_qty)).toFixed(4);
                // if(parseFloat(total_booking_price) > parseFloat(total_order_price))
                // {
                //     this.priceFlag = true;
                //     $.notify("Order total booking price must be less than or equal to order total price!", 'error');
                // }else{
                //     this.priceFlag = false;
                // }
            })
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
                                    let bk_qty = len > 0 ? ((po.qty * tex.unit_consumption) / len) : 0;
                                    tex.req_qty = bk_qty < 1 && bk_qty > 0 ? 1 : Math.round(bk_qty);
                                    tex.total_value = ((tex.req_qty > 0 ? parseFloat(tex.req_qty) : 0) * (tex.price > 0 ? parseFloat(tex.price) : 0)).toFixed(2);
                                }
                            });
                        });

                    }

                });


            } else {
                console.log('Not Matched');
            }
        },
        getShadeTexPreviousConsumption(singleBom, d, s, booked_data) {
            if (d.clr_id) {
                let texes = [];
                axios.post('/merch/thread-consumption-data', {
                    clr_id: d.clr_id,
                    shade_id: s.shade_id,
                    tex: s.tex,
                    buyer_id: this.fields.buyer_id
                })
                    .then(response => {
                        if (response.data.type === 'success') {
                            texes = response.data.shades;
                            Object.values(s.tex).forEach((tex) => {
                                if (texes.filter((t) => parseInt(t.tex_id) == parseInt(tex.id))[0]) {
                                    s.remarks = texes.filter((t) => parseInt(t.tex_id) == parseInt(tex.id))[0].remarks;
                                    tex.unit_consumption = parseFloat(texes.filter((t) => parseInt(t.tex_id) == parseInt(tex.id))[0].unit_consumption);
                                    tex.brand = texes.filter((t) => parseInt(t.tex_id) == parseInt(tex.id))[0].brand;
                                    let len = parseInt(tex.length);
                                    let bk_qty = len > 0 ? ((d.qty * tex.unit_consumption) / len) : 0;
                                    tex.booking_req_qty = bk_qty < 1 && bk_qty > 0 ? 1 : Math.round(bk_qty);
                                    tex.req_qty = bk_qty < 1 && bk_qty > 0 ? 1 : Math.round(bk_qty);
                                    let bookedQty = 0;
                                    if (
                                        booked_data &&
                                        booked_data[d.clr_id] &&
                                        booked_data[d.clr_id][s.shade_id] &&
                                        booked_data[d.clr_id][s.shade_id][texId]
                                    ) {
                                        bookedQty = parseFloat(booked_data[d.clr_id][s.shade_id][texId]) || 0;
                                    }
                                    tex.booked_qty = bookedQty;
                                    if (bookedQty > 0) {
                                        tex.req_qty = Math.max(0, tex.req_qty - bookedQty);
                                    }
                                    tex.total_value = ((tex.req_qty > 0 ? parseFloat(tex.req_qty) : 0) * (tex.price > 0 ? parseFloat(tex.price) : 0)).toFixed(2);
                                } else {
                                    tex.unit_consumption = 0;
                                    tex.brand = singleBom.brand;
                                    let len = parseInt(tex.length);
                                    let bk_qty = 0;
                                    tex.booking_req_qty = 0;
                                    tex.req_qty = 0;
                                    tex.booked_qty = 0;
                                    tex.total_value = 0;
                                }
                            });

                        } else {
                            Object.values(s.tex).forEach((tex) => {
                                tex.unit_consumption = 0;
                                tex.brand = singleBom.brand;
                                let len = parseInt(tex.length);
                                let bk_qty = 0;
                                tex.booking_req_qty = 0;
                                tex.req_qty = 0;
                                tex.booked_qty = 0;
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
        getAdditionalShadeTexPreviousConsumption(singleBom, index, d, s, booked_data) {
            if ([68,196,197,203].includes(Number(this.fields.buyer_id))) {
                let texes = [];
                axios.post('/merch/thread-consumption-data', {
                    clr_id: singleBom.orderDetails[0].orderPo[0].clr_id,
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
                                    let bk_qty = len > 0 ? ((d.qty * tex.unit_consumption) / len) : 0;
                                    tex.booking_req_qty = bk_qty < 1 && bk_qty > 0 ? 1 : Math.round(bk_qty);
                                    tex.req_qty = bk_qty < 1 && bk_qty > 0 ? 1 : Math.round(bk_qty);
                                    let bookedQty = 0;
                                    if (
                                        booked_data &&
                                        booked_data[0] &&
                                        booked_data[0][s.shade_id] &&
                                        booked_data[0][s.shade_id][texId]
                                    ) {
                                        bookedQty = parseFloat(booked_data[0][s.shade_id][texId]) || 0;
                                    }
                                    tex.booked_qty = bookedQty;
                                    if (bookedQty > 0) {
                                        tex.req_qty = Math.max(0, tex.req_qty - bookedQty);
                                    }
                                    tex.total_value = ((tex.req_qty > 0 ? parseFloat(tex.req_qty) : 0) * (tex.price > 0 ? parseFloat(tex.price) : 0)).toFixed(2);
                                } else {
                                    tex.unit_consumption = 0;
                                    tex.brand = singleBom.brand;
                                    let len = parseInt(tex.length);
                                    let bk_qty = 0;
                                    tex.booking_req_qty = 0;
                                    tex.req_qty = 0;
                                    tex.booked_qty = 0;
                                    tex.total_value = 0;
                                }
                            });

                        } else {
                            Object.values(s.tex).forEach((tex) => {
                                tex.unit_consumption = 0;
                                tex.brand = singleBom.brand;
                                let len = parseInt(tex.length);
                                let bk_qty = 0;
                                tex.booking_req_qty = 0;
                                tex.req_qty = 0;
                                tex.booked_qty = 0;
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
        availableColorHandeler(orderPos) {
            if ([68,196,197,203].includes(Number(this.fields.buyer_id))) {
                let orderPo = {}
                orderPo = JSON.parse(JSON.stringify(orderPos[0]));
                for (let inx = 0; inx < orderPos.length; inx++) {
                    if (orderPos[inx].shades && orderPos[inx].shades[0].shade_id && orderPos[inx].checked) {
                        orderPo = JSON.parse(JSON.stringify(orderPos[inx]));
                        break;
                    }
                }

                Object.values(orderPo.shades).forEach((shade) => {
                    shade.total_price = 0;
                    shade.total_booking_qty = 0;
                    shade.total_value = 0;
                    Object.values(shade.tex).forEach((tex) => {
                        tex.booking_req_qty = 0;
                        tex.req_qty = 0;
                        tex.total_value = 0;
                    });
                });

                orderPos.map((order_po) => {
                    if (order_po.color_name == "" && order_po.qty == 0) {
                        order_po.color_name = "";
                        order_po.clr_id = "";
                        order_po.remarks = "";
                        order_po.additional_color = "";
                        order_po.size_length = "";
                        order_po.tex_count = "";
                        order_po.thread_brand = "";
                        order_po.po_id = "";
                        order_po.qty = 0;
                        order_po.booking_req_qty = 0;
                        order_po.req_qty = 0;
                        order_po.req_value = 0;
                        order_po.booking_qty = 0;
                        order_po.booking_max_qty = 0;
                        order_po.shades = orderPo.shades;
                        order_po.texCount = orderPo.texCount;
                        order_po.totalTexCount = orderPo.totalTexCount;
                        order_po.booking_consumption = 0;
                        order_po.booking_unit_price = 0;
                        order_po.variation_unit_price = 0;
                        order_po.booking_value = 0;
                        order_po.total_booking_price = 0;
                        order_po.checked = true;
                    }
                })
            }
            this.onLoadTotalCalculation();
        },
    },
    computed: {
        totalBookingQty() {
            return parseInt(Math.round(this.singleBoms.reduce((total, singleBom, index) => total + singleBom.orderDetails[0].orderBom.total_booking_qty, 0)));
        },
        totalBookingRequireQty() {
            return parseInt(Math.round(this.singleBoms.reduce((total, singleBom, index) => total + singleBom.orderDetails[0].orderBom.total_booking_require_qty, 0)));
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
        },
        stockList()
        {
            let stock = Object.values(this.allStockData).length > 0 ? Object.values(this.allStockData).filter(item => {
                const anyConditionNonEmpty = Object.values(this.search_params).some(
                    value => value && value.trim() !== ''
                );

                if (!anyConditionNonEmpty) return true;

                return Object.entries(this.search_params).every(([key, conditionValue]) => {
                    const itemValue = (item[key] || '').toString().toLowerCase();
                    return conditionValue
                        ? itemValue.includes(conditionValue.toLowerCase().trim())
                        : true;
                });
            }) : [];
            return stock;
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
    background-color: yellow;
}
</style>

<template>
    <div class="load-costing">
        <div class="page-content content-show table-section-content" id="booking-details">
            <div class="panel panel-info border-panel">
                <div class="panel-heading">Order Booking For - <b>{{ summary.supplier_name }}</b></div>
                <div class="panel-body">
                    <div class="item_section">
                        <div v-for="(details, f) in getdata" :key="f">
                            <div class="panel border-1">
                                <div class="panel-body pb-0" :class="(details.depends_on === '2' || details.depends_on === '6' || details.depends_on === '3' || details.depends_on === '5')?'fixed_making':''">
                                    <div class='row'>
                                        <div class="col-sm-9">
                                            <div class="row" v-for="detailSingle in details.orderDetails">
                                                <div class='col-xs-12 col-sm-2 pr-0'>
                                                    <div class="form-group has-float-label">
                                                        <input type="text" class="form-control" id="style-no" :value="detailSingle.orderBom.stl_no" placeholder="Style No" autocomplete="off" readonly>
                                                        <label for="style-no">Style No</label>
                                                    </div>
                                                </div>
                                                <div class='col-xs-12 col-sm-2 pr-0'>
                                                    <div class="form-group has-float-label">
                                                        <input type="text" class="form-control" id="order-no" :value="detailSingle.orderBom.order_code" placeholder="Order No" autocomplete="off" readonly>
                                                        <label for="order-no">Order No</label>
                                                    </div>
                                                </div>
                                                <div class='col-xs-12 col-sm-2 pr-0'>
                                                    <div class="form-group has-float-label">
                                                        <input type="text" class="form-control" id="item-name" :value="detailSingle.orderBom.item_name" placeholder="Item Name" readonly>
                                                        <label for="item-name">Item Name</label>
                                                    </div>
                                                </div>

                                                <div class='col-sm-2 pr-0' v-if="details.depends_on !== '0' && details.depends_on !== '1'">
                                                    <div class="form-group has-float-label">
                                                        <input type="text" class="form-control" id="article" :value="detailSingle.orderBom.article_name" placeholder="Article" readonly>
                                                        <label for="article">Article </label>
                                                    </div>
                                                </div>
                                                <div class='col-xs-12 col-sm-2 pr-0'>
                                                    <div class="form-group has-float-label">
                                                        <input type="text" class="form-control" id="uom" :value="detailSingle.orderBom.uom" placeholder="UOM" autocomplete="off" readonly>
                                                        <label for="uom">UOM</label>
                                                    </div>
                                                </div>

                                                <div class='col-xs-12 col-sm-2 pr-0'>
                                                    <div class="form-group has-float-label" v-if="detailSingle.orderBom.mr_material_category_mcat_id === '1'">
                                                        <input type="text" class="form-control" id="width" :value="detailSingle.orderBom.size" placeholder="Width" autocomplete="off" readonly>
                                                        <label for="width">Width</label>
                                                    </div>
                                                </div>

                                            </div>

                                        </div>
                                        <div class="col-sm-3">
                                            <div class='pr0'>
                                                <div class="form-group has-float-label">
                                                    <textarea v-model="details.item_description" id="description" class="form-control" rows="3"></textarea>
                                                    <label for="description">Item Description</label>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row ">
                                        <table class="table table-bordered table-hover table-fixed table-head table-fiexed-section " id="itemList">
                                            <thead class="top_fixed_area">

                                                <tr class="text-center active ">
                                                    <th class="vertical-align" v-if="details.depends_on !== '0' && details.depends_on !== ''">
                                                        <p v-if="details.depends_on === '1' || details.depends_on === '3' || details.depends_on === '5'">Color</p>
                                                        <p v-if="details.depends_on === '2' || details.depends_on === '6' || details.depends_on === '3' || details.depends_on === '5'">Size</p>
                                                        <p v-if="details.depends_on === '4'">Country</p>
                                                    </th>
                                                    <template v-else>
                                                        <th class="vertical-align">Color</th>
                                                        <th class="vertical-align">Size</th>
                                                    </template>
                                                    <th class="vertical-align" width="120" v-if="details.depends_on === '0' || details.depends_on === '1'">Article</th>
                                                    <th class="vertical-align" width="120">Garments Qty</th>
                                                    <th class="vertical-align" width="120">Unit Consumption</th>
                                                    <th class="vertical-align" width="120">Unit Price ({{ details.uom }})</th>
                                                    <th class="vertical-align" width="120">Total Price ({{ details.uom }})</th>
                                                    <th class="vertical-align" width="80">Price Variation</th>
                                                    <th class="vertical-align" width="100">Required Qty ({{ details.uom }})</th>
                                                    <th class="vertical-align" width="140">Booking Qty ({{ details.uom }})</th>
                                                    <th class="vertical-align" width="120">Required Value</th>
                                                    <th v-if="details.item_name === 'Carton' && details.depends_on === '4'" class="vertical-align" width="120">Carton Type</th>
                                                </tr>
                                            </thead>
                                            <tbody class="xyz-body " v-for="orderDeta in details.orderDetails">
                                                <tr>
                                                    <template v-if="details.depends_on !== '0' && details.depends_on !== '' && details.item_name === 'Carton' && details.depends_on === '4'">
                                                        <td :colspan="12" class="text-right">
                                                            <span><b>Required Value: </b>{{ orderDeta.orderBom.precost_value }}</span>
                                                            <span class="mx-3"><b>Prev. Booking Value: </b>{{ orderDeta.orderBom.previous_booking_value }}</span>
                                                            <span><b>Remaining Booking Value: </b>{{ orderDeta.orderBom.remaining_value }}</span>
                                                        </td>
                                                    </template>
                                                    <template v-else-if="details.depends_on === '0' && details.depends_on === '' && details.item_name === 'Carton' && details.depends_on === '4'">
                                                        <td :colspan="13" class="text-right">
                                                            <span><b>Required Value: </b>{{ orderDeta.orderBom.precost_value }}</span>
                                                            <span class="mx-3"><b>Prev. Booking Value: </b>{{ orderDeta.orderBom.previous_booking_value }}</span>
                                                            <span><b>Remaining Booking Value: </b>{{ orderDeta.orderBom.remaining_value }}</span>
                                                        </td>
                                                    </template>
                                                    <template v-else-if="details.depends_on !== '0' && details.depends_on !== '' && details.item_name !== 'Carton' && details.depends_on !== '4'">
                                                        <td :colspan="11" class="text-right">
                                                            <span><b>Required Value: </b>{{ orderDeta.orderBom.precost_value }}</span>
                                                            <span class="mx-3"><b>Prev. Booking Value: </b>{{ orderDeta.orderBom.previous_booking_value }}</span>
                                                            <span><b>Remaining Booking Value: </b>{{ orderDeta.orderBom.remaining_value }}</span>
                                                        </td>
                                                    </template>
                                                    <template v-else-if="details.depends_on === '0' && details.item_name !== 'Carton' && details.depends_on !== '4'">
                                                        <td :colspan="12" class="text-right">
                                                            <span><b>Required Value: </b>{{ orderDeta.orderBom.precost_value }}</span>
                                                            <span class="mx-3"><b>Prev. Booking Value: </b>{{ orderDeta.orderBom.previous_booking_value }}</span>
                                                            <span><b>Remaining Booking Value: </b>{{ orderDeta.orderBom.remaining_value }}</span>
                                                        </td>
                                                    </template>
                                                </tr>
                                                <tr class="type-active">
                                                    <td v-if="orderDeta.orderBom.depends_on === '' || orderDeta.orderBom.depends_on === '0'" colspan="3"></td>
                                                    <td v-else colspan="2"></td>
                                                    <td>
                                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Garments Qty"  class="number fwb">
                                                            {{ orderDeta.orderBom.garments_qty }}
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Unit Consumption"  class="number fwb">
                                                            {{ orderDeta.orderBom.unit_consumption }}
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Unit Price"  class="number fwb">
                                                            {{ orderDeta.orderBom.precost_unit_price }}
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Price"  class="number fwb">
                                                            {{ orderDeta.orderBom.total_price }}
                                                        </a>
                                                    </td>
                                                    <td></td>
                                                    <td class="text-right">
                                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Requied Quantity"  class="number fwb">
                                                            {{ orderDeta.orderBom.precost_req_qty }}
                                                        </a>
                                                    </td>
                                                    <td></td>
                                                    <td class="text-right">
                                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Requied Value"  class="number fwb">
                                                            {{ orderDeta.orderBom.precost_value }}
                                                        </a>
                                                    </td>
                                                </tr>

                                                <template v-if="orderDeta.orderBom.depends_on === '' || orderDeta.orderBom.depends_on === '0'">
                                                    <tr>
                                                        <td class="text-right"> {{ details.color_name }}</td>
                                                        <td class="text-right"> {{ details.size }}</td>
                                                        <td class="text-right">
                                                            <v-select v-model="orderDeta.orderBom.art_id" :options="Object.values(articles)" label="art_name"
                                                                        :reduce="(art) => art.id"
                                                                        placeholder="Choose Article..."
                                                                        style="width:180px;background:white;">
                                                            </v-select>
                                                        </td>
                                                        <td class="text-right">
                                                            <!-- {{ orderDeta.orderBom.garments_qty }} -->
                                                            <input type="number" step="any" v-model="orderDeta.orderBom.booking_gatments_qty" class="form-control cursor-pointer" @input="changeSinGarmentQty(orderDeta.orderBom, orderDeta)">
                                                        </td>
                                                        <td class="table-warning" :class="orderDeta.orderBom.consumption_status">
                                                            <input type="number" step="any" :class="parseFloat(orderDeta.orderBom.total_booking_consumption) > parseFloat(orderDeta.orderBom.unit_consumption) ? 'text-danger' : ''" v-model="orderDeta.orderBom.total_booking_consumption" class="form-control cursor-pointer" @input="changeSinConsumption(orderDeta.orderBom, orderDeta)">
                                                        </td>

                                                        <td class="table-warning" :class="orderDeta.orderBom.price_status">
                                                            <input type="number" step="any" v-model="orderDeta.orderBom.booking_unit_price" class="form-control cursor-pointer" @input="changeSinPrice(orderDeta.orderBom, orderDeta)">
                                                        </td>
                                                        <td>{{ orderDeta.orderBom.total_booking_price }}</td>
                                                        <td>{{ orderDeta.orderBom.total_price_variation }}</td>

                                                        <td class="text-right"> {{ orderDeta.orderBom.total_booking_require_qty }}</td>
                                                        <td class="table-warning" :class="orderDeta.orderBom.qty_status">
                                                            <input type="number" step="any" v-model="orderDeta.orderBom.booking_qty" class="form-control cursor-pointer" @input="changeSinQty(orderDeta.orderBom, orderDeta)">
                                                        </td>

                                                        <td class="text-right" :class="parseFloat(orderDeta.orderBom.total_booking_value) > parseFloat(orderDeta.orderBom.remaining_value) ? 'text-danger' : ''"> {{ orderDeta.orderBom.total_booking_value }}</td>
                                                    </tr>
                                                </template>
                                                <template v-if="orderDeta.orderBom.depends_on === '1'" v-for="(item,k) in orderDeta.orderPo">
                                                    <tr>
                                                        <td>
                                                            <p>
                                                                <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Garments Color"  class="number fwb">
                                                                {{ item.color_name }}
                                                                </a>
                                                            </p>
                                                            <p>
                                                                <a v-if="item.remarks !== null && fields.buyer_id === '68'" data-toggle="tooltip" data-placement="top" title="" data-original-title="PC9"  class="number fwb">
                                                                {{ item.remarks }}  &nbsp; | &nbsp;
                                                                </a>
                                                                <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Color Name"  class="number fwb">
                                                                {{ item.additional_color }}
                                                                </a>
                                                            </p>
                                                        </td>
                                                        <td class="text-right">
                                                            <v-select v-model="item.art_id" :options="Object.values(articles)" label="art_name"
                                                                        :reduce="(art) => art.id"
                                                                        placeholder="Choose Article..."
                                                                        style="width:180px;background:white;">
                                                            </v-select>
                                                        </td>
                                                        <!-- <td class="text-right" v-if="orderDeta.po_status === 'yes'"> {{ item.qty }}</td> -->
                                                        <td class="table-warning" :class="item.garment_qty_status">
                                                            <input type="number" step="any" v-model="item.qty" class="form-control cursor-pointer" @input="changeGarmentQty(k,orderDeta.orderPo, orderDeta.orderBom.garments_qty, orderDeta)">
                                                        </td>
                                                        <td class="table-warning" :class="item.consumption_status">
                                                            <input type="number" step="any" v-model="item.booking_consumption" class="form-control cursor-pointer" @input="changeConsumption(k,orderDeta.orderPo, orderDeta.orderBom.unit_consumption, orderDeta)">
                                                        </td>

                                                        <td class="table-warning" :class="item.price_status">
                                                            <input type="number" step="any" v-model="item.booking_unit_price" class="form-control cursor-pointer" @input="changePrice(k,orderDeta.orderPo, orderDeta.orderBom.total_price, orderDeta)">
                                                        </td>
                                                        <td>{{ item.total_booking_price }}</td>
                                                        <td>{{ item.variation_unit_price }}</td>

                                                        <td class="text-right"> {{ item.booking_max_qty }}</td>
                                                        <td class="table-warning":class="item.qty_status">
                                                            <input type="number" step="any" v-model="item.booking_qty" class="form-control cursor-pointer" @input="changeQty(k,orderDeta.orderPo, orderDeta.orderBom.total_booking_price, orderDeta)">
                                                        </td>

                                                        <td class="text-right"> {{ item.booking_value }}</td>
                                                    </tr>
                                                </template>
                                                <template v-if="orderDeta.orderBom.depends_on === '3' || orderDeta.orderBom.depends_on === '5'" v-for="(po,c) in orderDeta.orderPo">
                                                    <tr class="type-active top_fixed_area">
                                                        <td colspan="7">
                                                            <h4 class="capilize" >
                                                                <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Garments Color"  class="number fwb">
                                                                    {{ po.color_name }}
                                                                </a>
                                                                <a v-if="orderDeta.orderBom.depends_on === '5'" data-toggle="tooltip" data-placement="top" title="" data-original-title="PO NO"  class="number fwb">
                                                                &nbsp; &nbsp; | &nbsp; &nbsp; {{ po.po_no }}
                                                                </a>
                                                                <!-- <a v-if="po.remarks !== null && fields.buyer_id === '68'" data-toggle="tooltip" data-placement="top" title="" data-original-title="PC9"  class="number fwb">
                                                                &nbsp; &nbsp; | &nbsp; &nbsp; {{ po.remarks }}
                                                                </a> -->
                                                                <a v-if="po.additional_color !== null && fields.buyer_id === '68'" data-toggle="tooltip" data-placement="top" title="" data-original-title="Color Name"  class="number fwb">
                                                                &nbsp; &nbsp; | &nbsp; &nbsp; {{ po.additional_color }}
                                                                </a>
                                                            </h4>
                                                        </td>
                                                        <td colspan="2">
                                                            <h4 class="capilize" >
                                                                <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Qty Summary"  class="number fwb">
                                                                    {{ po.size_wise_qty }}
                                                                </a>
                                                            </h4>
                                                        </td>
                                                    </tr>
                                                    <template v-for="(item, k) in po.poSize">
                                                        <tr>
                                                            <td>
                                                                <p>
                                                                    <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Garments Size"  class="number fwb">
                                                                        {{ item.size_name }}
                                                                    </a>
                                                                </p>
                                                            </td>


                                                            <td class="text-right"> {{ item.qty }}</td>

                                                            <td class="table-warning" :class="item.consumption_status">
                                                                <input type="number" step="any" v-model="item.booking_consumption" class="form-control cursor-pointer" @input="changeMultiConsumption(k,orderDeta.orderPo,po.poSize, orderDeta.orderBom.unit_consumption, orderDeta)">
                                                            </td>

                                                            <td class="table-warning" :class="item.price_status">
                                                                <input type="number" step="any" v-model="item.booking_unit_price" class="form-control cursor-pointer" @input="changeMultiPrice(k,orderDeta.orderPo,po.poSize, summary.total_price, orderDeta)">
                                                            </td>
                                                            <td>{{ item.total_booking_price }}</td>
                                                            <td>{{ parseFloat(item.variation_unit_price).toFixed(4) }}</td>

                                                            <td class="text-right"> {{ item.booking_max_qty }}</td>
                                                            <td class="table-warning":class="item.qty_status">
                                                                <input type="number" step="any" v-model="item.booking_qty" class="form-control cursor-pointer" @input="changeMultiQty(k,orderDeta.orderPo,po.poSize, orderDeta.orderBom.total_booking_price, orderDeta)">
                                                            </td>

                                                            <td class="text-right"> {{ item.booking_value }}</td>
                                                        </tr>
                                                    </template>
                                                </template>
                                                <template v-if="orderDeta.orderBom.depends_on === '2' || orderDeta.orderBom.depends_on === '6'" v-for="(item,k) in orderDeta.poSize">

                                                    <tr>
                                                        <td>
                                                            <p>
                                                                <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Garments Color"  class="number fwb">
                                                                    {{ item.size_name }}
                                                                </a>
                                                            </p>
                                                        </td>

                                                        <td class="text-right"> {{ item.qty }}</td>

                                                        <td class="table-warning" :class="item.consumption_status">
                                                            <input type="number" step="any" v-model="item.booking_consumption" class="form-control cursor-pointer" @input="changeConsumption(k,orderDeta.poSize, orderDeta.orderBom.unit_consumption, orderDeta)">
                                                        </td>

                                                        <td class="table-warning" :class="item.price_status">
                                                            <input type="number" step="any" v-model="item.booking_unit_price" class="form-control cursor-pointer" @input="changePrice(k,orderDeta.poSize, orderDeta.orderBom.total_price, orderDeta)">
                                                        </td>
                                                        <td>{{ item.total_booking_price }}</td>
                                                        <td>{{ parseFloat(item.variation_unit_price).toFixed(4) }}</td>

                                                        <td class="text-right"> {{ item.booking_max_qty }}</td>
                                                        <td class="table-warning":class="item.qty_status">
                                                            <input type="number" step="any" v-model="item.booking_qty" class="form-control cursor-pointer" @input="changeQty(k,orderDeta.poSize, orderDeta.orderBom.total_booking_price, orderDeta)">
                                                        </td>

                                                        <td class="text-right"> {{ item.booking_value }}</td>
                                                    </tr>
                                                </template>
                                                <template v-if="orderDeta.orderBom.depends_on === '4'" v-for="(item,k) in orderDeta.orderPo">
                                                    <tr>
                                                        <td>
                                                            <p>
                                                                <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Country"  class="number fwb">
                                                                {{ item.po_delivery_country_name }}
                                                                </a>
                                                            </p>
                                                            <p>
                                                                <a v-if="item.remarks !== null && fields.buyer_id === '68'" data-toggle="tooltip" data-placement="top" title="" data-original-title="PC9"  class="number fwb">
                                                                {{ item.remarks }}  &nbsp; | &nbsp;
                                                                </a>
                                                                <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Color Name"  class="number fwb">
                                                                {{ item.additional_color }}
                                                                </a>
                                                            </p>
                                                        </td>
                                                        <!-- <td class="text-right" v-if="orderDeta.po_status === 'yes'"> {{ item.qty }}</td> -->
                                                        <td class="table-warning" :class="item.garment_qty_status">
                                                            <input type="number" step="any" v-model="item.qty" class="form-control cursor-pointer" @input="changeGarmentQty(k,orderDeta.orderPo, orderDeta.orderBom.garments_qty, orderDeta)">
                                                        </td>
                                                        <td class="table-warning" :class="item.consumption_status">
                                                            <input type="number" step="any" v-model="item.booking_consumption" class="form-control cursor-pointer" @input="changeConsumption(k,orderDeta.orderPo, orderDeta.orderBom.unit_consumption, orderDeta)">
                                                        </td>

                                                        <td class="table-warning" :class="item.price_status">
                                                            <input type="number" step="any" v-model="item.booking_unit_price" class="form-control cursor-pointer" @input="changePrice(k,orderDeta.orderPo, orderDeta.orderBom.total_price, orderDeta)">
                                                        </td>
                                                        <td>{{ item.total_booking_price }}</td>
                                                        <td>{{ item.variation_unit_price }}</td>

                                                        <td class="text-right"> {{ item.booking_max_qty }}</td>
                                                        <td class="table-warning":class="item.qty_status">
                                                            <input type="number" step="any" v-model="item.booking_qty" class="form-control cursor-pointer" @input="changeQty(k,orderDeta.orderPo, orderDeta.orderBom.total_booking_price, orderDeta)">
                                                        </td>

                                                        <td class="text-right"> {{ item.booking_value }}</td>
                                                        <td v-if="details.item_name === 'Carton' && details.depends_on === '4'" class="text-right">
                                                            <v-select v-model="item.carton_type_id" :options="cartontypes" label="type" :reduce="type=>type.id" placeholder="Choose Carton Type">
                                                                <template slot="option.id" slot-scope="option">
                                                                  <div style="display: flex; align-items: baseline">
                                                                    <p>{{ option.type }}</p>
                                                                  </div>
                                                                </template>
                                                            </v-select>
                                                        </td>
                                                    </tr>
                                                </template>
                                                <tr v-if="orderDeta.orderBom.depends_on !== '' && orderDeta.orderBom.depends_on > 0 ">
                                                    <td class="tsticky-bottom"  :colspan="orderDeta.orderBom.depends_on == '1' ? 2  : 1"><h4 class="capilize fwb">Total</h4></td>
                                                    <td class="fwb tsticky-bottom text-right">
                                                        <p v-if="orderDeta.total_garments > orderDeta.orderBom.garments_qty" class="text-red">{{ orderDeta.total_garments }}</p>
                                                        <p v-else>{{ orderDeta.total_garments }}</p>
                                                    </td>
                                                    <td class="fwb tsticky-bottom">
                                                        <p v-if="orderDeta.total_book_consum > orderDeta.orderBom.unit_consumption" class="text-red">{{ orderDeta.total_book_consum }}</p>
                                                        <p v-else>{{ orderDeta.total_book_consum }}</p>
                                                    </td>
                                                    <td class="fwb tsticky-bottom">{{ orderDeta.total_book_unit_price }}</td>
                                                    <td class="fwb tsticky-bottom">
                                                        <p v-if="orderDeta.total_book_price > orderDeta.orderBom.total_price" class="text-red">{{ orderDeta.total_book_price }}</p>
                                                        <p v-else>{{ orderDeta.total_book_price }}</p>
                                                    </td>
                                                    <td class="fwb tsticky-bottom">{{ orderDeta.total_price_varia }}</td>

                                                    <td class="text-right fwb tsticky-bottom">
                                                        <p v-if="orderDeta.total_book_max_req_qty > Math.round(orderDeta.orderBom.precost_req_qty)" class="text-red">{{ orderDeta.total_book_max_req_qty }}</p>
                                                        <p v-else>{{ orderDeta.total_book_max_req_qty }}</p>
                                                    </td>
                                                    <td class="fwb tsticky-bottom">
                                                        <p v-if="orderDeta.total_book_req_qty > orderDeta.total_book_max_req_qty" class="text-red">{{ orderDeta.total_book_req_qty }}</p>
                                                        <p v-else>{{ orderDeta.total_book_req_qty }}</p>

                                                    </td>

                                                    <td class="text-right fwb tsticky-bottom">
                                                        <p v-if="parseFloat(orderDeta.total_book_value) > parseFloat(orderDeta.orderBom.remaining_value)" class="text-red">{{ orderDeta.total_book_value }}</p>
                                                        <p v-else>{{ orderDeta.total_book_value }}</p>
                                                    </td>
                                                    <td v-if="details.item_name === 'Carton' && details.depends_on === '4'"></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <br>
                        </div>

                    </div>
                    <div class="panel panel-info border-panel">
                        <div class="panel-body">
                            <div class='row'>
                                <div class='col-xs-12 col-sm-3'>
                                    <div class="form-group has-float-label mb-0">
                                        <textarea v-model="booking_master.remarks" id="remarks" class="form-control" rows="2"></textarea>
                                        <label for="remarks">Remarks</label>
                                    </div>
                                </div>
                                <div class='col-sm-1 p-0'>
                                    <div class="form-group has-float-label has-required mb-0">
                                        <input type="number" step="any" class="form-control" id="total-garments" placeholder="Total Garments Qty" v-model="cal_summary.garment_qty" required readonly>
                                        <label for="total-garments"> Garments</label>
                                    </div>
                                </div>
                                <div class='col-sm-2 pr-0'>
                                    <div class="form-group has-float-label has-required mb-0">
                                        <input type="number" step="any" class="form-control" id="total-qty" placeholder="Total Qty" v-model="cal_summary.qty" required readonly>
                                        <label for="total-qty"> Total Qty</label>
                                    </div>
                                </div>
                                <div class='col-sm-2 pr-0'>
                                    <div class="form-group has-float-label has-required mb-0">
                                        <input type="number" step="any" class="form-control" id="total-value" placeholder="Total Value" v-model="cal_summary.value" required @input="totalValueChange()">
                                        <label for="total-value"> Total Value</label>
                                    </div>
                                </div>
                                <div class='col-xs-12 col-sm-2'>
                                    <div class="form-group has-float-label has-required mb-0">
                                        <input type="date" class="form-control" id="piDate" placeholder=" Ex-Mil Date" v-model="booking_master.delivery_date" required>
                                        <label for="piDate"> Ex-Mil Date</label>
                                    </div>
                                </div>
                                <div class='col-xs-12 col-sm-2 pr0'>

                                    <div class="submit-invoice invoice-save-btn pull-right">
                                        <button type="button" class="btn btn-outline-success" @click="formSubmit()"> <i class="fa fa-save"></i> Update</button>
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

    export default {
        name: "BookingDetailsEdit",
        data() {
            return {
                url: window.location.origin,
                booking_supplier_id : '',
                garmentFlag: true,
                comsumptionFlag: true,
                priceFlag: true,
                qtyFlag: true,
                req_value: 0,
                cal_summary: {
                    qty: 0,
                    value: 0,
                    garment_qty: 0
                }

            }
        },
        props:['getdata', 'summary', 'fields', 'suppliers','booking_master', 'cartontypes','articles'],
        created(){
            setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
            setTimeout(function(){
                $('html, body').animate({
                    scrollTop: $("#booking-details").offset().top
                }, 2000);
            }, 400);
            this.summary.total_price = parseFloat(this.summary.unit_consumption * this.summary.precost_unit_price).toFixed(4);
            this.fields.shipment_date = this.booking_master.delivery_date;
            setTimeout(() => this.summaryChangeData(), 500);
            this.onLoadSummary();

        },
        methods:{
            summaryChangeData(){
                $(".price-amount").each(function(index, el) {
                    $(this).focus();
                    return false;
                });
            },
            onLoadSummary(){
                this.cal_summary.qty = this.booking_master.total_booking_qty;
                this.cal_summary.value = this.booking_master.total_booking_value;
                let garmentQty = 0;
                let totalVa = 0;
                $.each(this.getdata, function(index, details){
                    $.each(details.orderDetails, function(index1, orderDeta) {
                        if(parseInt(orderDeta.orderBom.depends_on) > 0){
                            totalVa += parseFloat(orderDeta.total_book_value);
                            garmentQty += parseFloat(orderDeta.total_garments);
                        }else{
                            totalVa += parseFloat(orderDeta.orderBom.total_booking_value);
                            garmentQty += parseFloat(orderDeta.orderBom.booking_gatments_qty);
                        }
                    });
                });
                this.cal_summary.garment_qty = parseInt(garmentQty);
                this.req_value = parseFloat(totalVa).toFixed(2);
            },
            summaryCalChange(){
                let totalVa = 0;
                let totalQty = 0;
                let garmentQty = 0;
                $.each(this.getdata, function(index, details){
                    $.each(details.orderDetails, function(index1, orderDeta) {
                        if(parseInt(orderDeta.orderBom.depends_on) > 0){
                            totalVa += parseFloat(orderDeta.total_book_value);
                            totalQty += parseFloat(orderDeta.total_book_req_qty);
                            garmentQty += parseFloat(orderDeta.total_garments);
                        }else{
                            totalVa += parseFloat(orderDeta.orderBom.total_booking_value);
                            totalQty += parseFloat(orderDeta.orderBom.booking_qty);
                            garmentQty += parseFloat(orderDeta.orderBom.booking_gatments_qty);
                        }
                    });
                });

                this.cal_summary.qty = parseFloat(totalQty);
                this.cal_summary.value = parseFloat(totalVa).toFixed(2);
                this.req_value = this.cal_summary.value;
                this.cal_summary.garment_qty = parseInt(garmentQty);
            },
            changeGarmentQty(key, items, req, itemSum){
                let garmentQty = 0;
                let item = items[key];
                $.each(items, function(index, val){
                    if(val.qty !== ''){
                        garmentQty += parseFloat(val.qty);
                    }

                    if(parseInt(val.qty) === 0 || val.qty == ''){
                        val.booking_consumption = 0;
                        val.booking_unit_price = 0;
                    }else{
                        if(parseFloat(val.booking_consumption) === 0){
                            val.booking_consumption = itemSum.orderBom.unit_consumption;
                        }

                        if(parseFloat(val.booking_unit_price) === 0){
                            val.booking_unit_price = itemSum.orderBom.precost_unit_price
                        }
                    }
                });
                itemSum.total_garments = garmentQty;
                if(parseFloat(garmentQty) > parseFloat(req)){
                    $.notify("The garment qty can't exceed the costing garment qty!", 'error');
                    this.garmentFlag = false;
                    item.garment_qty_status = 'table-danger';
                }else{
                    this.garmentFlag = true;
                    $.each(items, function(index, val){
                        val.garment_qty_status = 'table-warning';
                    });
                }
                this.changeConsumption(key, items, req, itemSum);
            },
            changeConsumption(key, items, req, itemSum){
                let self = this;
                let item = items[key];
                if(itemSum.orderBom.uom === 'Gross'){
                    item.booking_max_qty = parseFloat((item.booking_consumption*item.qty)/144).toFixed(2);
                }else if(itemSum.orderBom.uom === 'Dozen'){
                    item.booking_max_qty = parseFloat((item.booking_consumption*item.qty)/12).toFixed(2);
                }else if(self.fields.buyer_id === '68' && itemSum.orderBom.uom === 'Yard'){
                    item.booking_max_qty = Math.floor(item.booking_consumption*item.qty);
                }else{
                    item.booking_max_qty = Math.round(item.booking_consumption*item.qty);
                }
                if(typeof itemSum.orderBom.increase_status !== 'undefined' && itemSum.orderBom.increase_status === 1){
                    $.each(itemSum.orderBom.buyer_items, function(index, el) {
                        let toQty = el.to_qty !== null?el.to_qty:100000;
                        if (item.booking_max_qty >= el.form_qty && item.booking_max_qty <= toQty) {
                            item.booking_max_qty = parseFloat(item.booking_max_qty) + parseFloat(el.extra_qty);
                            // break;
                            return false;
                        }
                    });
                }
                item.booking_qty = item.booking_max_qty;

                item.total_booking_price = parseFloat(item.booking_unit_price*item.booking_consumption).toFixed(4);
                item.variation_unit_price = parseFloat(itemSum.orderBom.precost_unit_price - item.booking_unit_price).toFixed(4);
                item.booking_value = parseFloat(item.booking_unit_price*item.booking_qty).toFixed(2);

                let total = 0;
                let bookingConsum = 0;
                let bookingMaxQty = 0;
                let bookingValue = 0;
                let totalPrice = 0;

                $.each(items, function(index, val){
                    if(val.booking_consumption !== ''){
                        /*if(itemSum.orderBom.uom === 'Gross'){
                            val.booking_max_qty = parseFloat((val.booking_consumption*val.qty)/144).toFixed(2);
                        }else if(itemSum.orderBom.uom === 'Dozen'){
                            val.booking_max_qty = parseFloat((val.booking_consumption*val.qty)/12).toFixed(2);
                        }else if(self.fields.buyer_id === '68' && itemSum.orderBom.uom === 'Yard'){
                            val.booking_max_qty = Math.floor(val.booking_consumption*val.qty);
                        }else{
                            val.booking_max_qty = Math.round(val.booking_consumption*val.qty);
                        }
                        if(typeof itemSum.orderBom.increase_status !== 'undefined' && itemSum.orderBom.increase_status === 1){
                            $.each(itemSum.orderBom.buyer_items, function(index, el) {
                                let toQty = el.to_qty !== null?el.to_qty:100000;
                                if (val.booking_max_qty >= el.form_qty && val.booking_max_qty <= toQty) {
                                    val.booking_max_qty = parseFloat(val.booking_max_qty) + parseFloat(el.extra_qty);
                                    // break;
                                    return false;
                                }
                            });
                        }
                        val.booking_qty = val.booking_max_qty;

                        val.total_booking_price = parseFloat(val.booking_unit_price*val.booking_consumption).toFixed(4);
                        val.variation_unit_price = parseFloat(itemSum.orderBom.precost_unit_price - val.booking_unit_price).toFixed(4);
                        val.booking_value = parseFloat(val.booking_unit_price*val.booking_qty).toFixed(2);*/
                        total += parseFloat(parseFloat(val.booking_consumption).toFixed(4));
                        totalPrice += parseFloat(val.total_booking_price);
                        bookingMaxQty += parseFloat(val.booking_max_qty);
                        bookingValue += parseFloat(val.booking_value);
                    }
                });
                if(parseFloat(total) > 0){
                    itemSum.total_book_consum = parseFloat(parseFloat(total)/items.length).toFixed(4);
                }
                // if(parseFloat(itemSum.total_book_consum) > parseFloat(req)){
                //     $.notify("The booking consumption can't exceed the unit consumption!", 'error');
                //     this.comsumptionFlag = false;
                //     item.consumption_status = 'table-danger';
                // }else{
                //     this.comsumptionFlag = true;
                //     $.each(items, function(index, val){
                //         val.consumption_status = 'table-warning';
                //     });
                // }
                if(parseFloat(totalPrice) > 0){
                    itemSum.total_book_price = parseFloat(totalPrice/items.length).toFixed(4);
                    itemSum.total_price_varia = parseFloat(itemSum.orderBom.total_price-itemSum.total_book_price).toFixed(4);
                }
                if(parseFloat(bookingMaxQty) > 0){
                    if(itemSum.orderBom.uom === 'Gross' || itemSum.orderBom.uom === 'Dozen'){
                       itemSum.total_book_max_req_qty = parseFloat(bookingMaxQty).toFixed(2);
                    }else{
                        itemSum.total_book_max_req_qty = Math.round(bookingMaxQty);
                    }
                    itemSum.orderBom.booking_qty = itemSum.total_book_max_req_qty;
                    itemSum.total_book_req_qty = itemSum.total_book_max_req_qty;
                }

                if(parseFloat(bookingValue) > 0){
                    itemSum.total_book_value = parseFloat(parseFloat(bookingValue)).toFixed(2);
                    itemSum.orderBom.total_booking_value = itemSum.total_book_value;
                }
                this.summaryCalChange();
            },
            changePrice(key, items, req, itemSum){
                let item = items[key];
                let total = 0;
                let bookingValue = 0;
                let totalPrice = 0;
                $.each(items, function(index, val){
                    if(val.booking_unit_price !== ''){
                        val.total_booking_price = parseFloat(val.booking_unit_price*val.booking_consumption).toFixed(4);
                        val.variation_unit_price = parseFloat(itemSum.orderBom.precost_unit_price - val.booking_unit_price).toFixed(4);
                        val.booking_value = parseFloat(val.booking_unit_price*val.booking_qty).toFixed(2);
                        total += parseFloat(parseFloat(val.booking_unit_price).toFixed(4));
                        totalPrice += parseFloat(val.total_booking_price);
                        bookingValue += parseFloat(val.booking_value);
                    }
                });

                if(parseFloat(totalPrice) > 0){
                    itemSum.total_book_price = parseFloat(parseFloat(totalPrice)/items.length).toFixed(4);
                    itemSum.total_price_varia = parseFloat(itemSum.orderBom.total_price-itemSum.total_book_price).toFixed(4);
                }
                // if(parseFloat(itemSum.total_book_price) > parseFloat(req)){
                //     $.notify("The booking price can't exceed the unit price!", 'error');
                //     this.priceFlag = false;
                //     item.price_status = 'table-danger';
                // }else{
                //     this.priceFlag = true;
                //     $.each(items, function(index, val){
                //         val.price_status = 'table-warning';
                //     });
                // }

                if(parseFloat(total) > 0){
                    itemSum.booking_unit_price = parseFloat(total/items.length).toFixed(4);
                    itemSum.total_book_unit_price = itemSum.booking_unit_price;
                }

                if(parseFloat(bookingValue) > 0){
                    itemSum.total_book_value = parseFloat(bookingValue).toFixed(2);
                    itemSum.orderBom.total_booking_value = itemSum.total_book_value;
                }
                this.summaryCalChange();
            },
            changeQty(key, items, req, itemSum){
                let item = items[key];

                item.booking_value = parseFloat(item.booking_unit_price*item.booking_qty).toFixed(2);
                // if(parseFloat(item.booking_value) > parseFloat(item.req_value)){
                //     $.notify("The booking qty can't exceed the booking required qty!", 'error');
                //     item.booking_qty = item.booking_max_qty;
                //     item.booking_value = parseFloat(item.booking_unit_price*item.booking_qty).toFixed(2);
                // }
                let bookingQty = 0;
                let bookingVal = 0;
                $.each(items, function(index, val){
                    if(val.booking_qty !== ''){
                        bookingQty += parseFloat(val.booking_qty);
                        bookingVal += parseFloat(val.booking_value);
                    }
                });

                if(itemSum.orderBom.uom === 'Gross' || itemSum.orderBom.uom === 'Dozen'){
                    itemSum.total_book_req_qty = parseFloat(bookingQty).toFixed(2);
                }else{
                    itemSum.total_book_req_qty = Math.round(bookingQty);
                }
                itemSum.orderBom.booking_qty = itemSum.total_book_req_qty;
                itemSum.total_book_value = parseFloat(bookingVal).toFixed(2);
                itemSum.orderBom.total_booking_value = itemSum.total_book_value;
                console.log(itemSum.total_book_req_qty);
                this.summaryCalChange();
            },
            changeMultiConsumption(key, multiItems, items, req, itemSum){
                // console.log(key, items)
                let self = this;
                let item = items[key];
                if(itemSum.orderBom.uom === 'Gross'){
                    item.booking_max_qty = parseFloat((item.booking_consumption*item.qty)/144).toFixed(2);
                }else if(itemSum.orderBom.uom === 'Dozen'){
                    item.booking_max_qty = parseFloat((item.booking_consumption*item.qty)/12).toFixed(2);
                }else if(self.fields.buyer_id === '68' && itemSum.orderBom.uom === 'Yard'){
                    item.booking_max_qty = Math.floor(item.booking_consumption*item.qty);
                }else{
                    item.booking_max_qty = Math.round(item.booking_consumption*item.qty);
                }
                item.booking_qty = item.booking_max_qty;
                item.total_booking_price = parseFloat(item.booking_unit_price*item.booking_consumption).toFixed(4);
                item.variation_unit_price = parseFloat(itemSum.orderBom.precost_unit_price - item.booking_unit_price).toFixed(4);
                item.booking_value = parseFloat(item.booking_unit_price*item.booking_qty).toFixed(2);

                let total = 0;
                let bookingConsum = 0;
                let bookingMaxQty = 0;
                let bookingValue = 0;
                let totalPrice = 0;
                let itemCount = 0;

                $.each(multiItems, function(i, mitem){
                    $.each(mitem.poSize, function(index, val){
                        if(val.booking_consumption !== ''){
                            itemCount += 1;

                            total += parseFloat(parseFloat(val.booking_consumption).toFixed(4));
                            totalPrice += parseFloat(val.total_booking_price);
                            bookingMaxQty += parseFloat(val.booking_max_qty);
                            bookingValue += parseFloat(val.booking_value);
                        }
                    });
                });
                if(parseFloat(total) > 0){
                    itemSum.total_book_consum = parseFloat(parseFloat(total)/itemCount).toFixed(4);
                }
                // if(parseFloat(itemSum.total_book_consum) > parseFloat(req)){
                //     $.notify("The booking consumption can't exceed the unit consumption!", 'error');
                //     this.comsumptionFlag = false;
                //     item.consumption_status = 'table-danger';
                // }else{
                //     this.comsumptionFlag = true;
                //     $.each(multiItems, function(i, mitem){
                //         $.each(mitem.poSize, function(index, val){
                //             val.consumption_status = 'table-warning';
                //         });
                //     });
                // }
                if(parseFloat(totalPrice) > 0){
                    itemSum.total_book_price = parseFloat(totalPrice/itemCount).toFixed(4);
                    itemSum.total_price_varia = parseFloat(itemSum.orderBom.total_price-itemSum.total_book_price).toFixed(4);
                }
                if(parseFloat(bookingMaxQty) > 0){
                    if(itemSum.orderBom.uom === 'Gross' || itemSum.orderBom.uom === 'Dozen'){
                       itemSum.total_book_max_req_qty = parseFloat(bookingMaxQty).toFixed(2);
                    }else{
                        itemSum.total_book_max_req_qty = Math.round(bookingMaxQty);
                    }
                    itemSum.orderBom.booking_qty = itemSum.total_book_max_req_qty;
                    itemSum.total_book_req_qty = itemSum.total_book_max_req_qty;
                }

                if(parseFloat(bookingValue) > 0){
                    itemSum.total_book_value = parseFloat(parseFloat(bookingValue)).toFixed(2);
                    itemSum.orderBom.total_booking_value = itemSum.total_book_value;
                }
                this.summaryCalChange();
            },
            changeMultiPrice(key, multiItems, items, req, itemSum){
                let item = items[key];
                let total = 0;
                let bookingValue = 0;
                let totalPrice = 0;
                let itemCount = 0;
                $.each(multiItems, function(i, mitem){
                    $.each(mitem.poSize, function(index, val){
                        if(val.booking_unit_price !== ''){
                            itemCount += 1;
                            val.total_booking_price = parseFloat(val.booking_unit_price*val.booking_consumption).toFixed(4);
                            val.variation_unit_price = parseFloat(itemSum.orderBom.precost_unit_price - val.booking_unit_price).toFixed(4);
                            val.booking_value = parseFloat(val.booking_unit_price*val.booking_qty).toFixed(2);
                            total += parseFloat(parseFloat(val.booking_unit_price).toFixed(4));
                            totalPrice += parseFloat(val.total_booking_price);
                            bookingValue += parseFloat(val.booking_value);
                        }
                    });
                });

                if(parseFloat(totalPrice) > 0){
                    itemSum.total_book_price = parseFloat(parseFloat(totalPrice)/itemCount).toFixed(4);
                    itemSum.total_price_varia = parseFloat(itemSum.orderBom.total_price-itemSum.total_book_price).toFixed(4);
                }
                // if(parseFloat(itemSum.total_book_price) > parseFloat(req)){
                //     $.notify("The booking price can't exceed the unit price!", 'error');
                //     this.priceFlag = false;
                //     item.price_status = 'table-danger';
                // }else{
                //     this.priceFlag = true;
                //     $.each(multiItems, function(i, mitem){
                //         $.each(mitem.poSize, function(index, val){
                //             val.price_status = 'table-warning';
                //         });
                //     });
                // }

                if(parseFloat(total) > 0){
                    itemSum.booking_unit_price = parseFloat(total/itemCount).toFixed(4);
                    itemSum.total_book_unit_price = itemSum.booking_unit_price;
                }

                if(parseFloat(bookingValue) > 0){
                    itemSum.total_book_value = parseFloat(bookingValue).toFixed(2);
                    itemSum.orderBom.total_booking_value = itemSum.total_book_value;
                }
                this.summaryCalChange();
            },
            changeMultiQty(key, multiItems, items, req, itemSum){
                let item = items[key];
                // if(parseFloat(item.booking_qty) > parseFloat(item.booking_max_qty)){
                //     $.notify("The booking qty can't exceed the booking required qty!", 'error');
                //     item.booking_qty = item.booking_max_qty;
                // }
                item.booking_value = parseFloat(item.booking_unit_price*item.booking_qty).toFixed(2);
                let bookingQty = 0;
                let bookingValue = 0;
                let bookingMaxQty = 0;
                let self = this;
                $.each(multiItems, function(i, mitem){
                    $.each(mitem.poSize, function(index, val){
                        if(itemSum.orderBom.uom === 'Gross'){
                            val.booking_max_qty = parseFloat((val.booking_consumption*val.qty)/144).toFixed(2);
                        }else if(itemSum.orderBom.uom === 'Dozen'){
                            val.booking_max_qty = parseFloat((val.booking_consumption*val.qty)/12).toFixed(2);
                        }else if(self.fields.buyer_id === '68' && itemSum.orderBom.uom === 'Yard'){
                            val.booking_max_qty = Math.floor(val.booking_consumption*val.qty);
                        }else{
                            val.booking_max_qty = Math.round(val.booking_consumption*val.qty);
                        }
                        bookingMaxQty += parseFloat(val.booking_max_qty);
                        if(val.booking_qty !== ''){
                            bookingQty += parseFloat(val.booking_qty);
                            bookingValue += parseFloat(val.booking_value);
                        }
                    });
                });
                if(itemSum.orderBom.uom === 'Gross' || itemSum.orderBom.uom === 'Dozen'){
                    itemSum.total_book_req_qty = parseFloat(bookingQty).toFixed(2);
                    itemSum.total_book_max_req_qty = parseFloat(bookingMaxQty).toFixed(2);
                }else{
                    itemSum.total_book_req_qty = Math.round(bookingQty);
                    itemSum.total_book_max_req_qty = Math.round(bookingMaxQty);
                }
                itemSum.orderBom.booking_qty = itemSum.total_book_req_qty;
                itemSum.total_book_value = parseFloat(bookingValue).toFixed(2);
                itemSum.orderBom.total_booking_value = itemSum.total_book_value;
                this.summaryCalChange();
            },
            changeSummary(item, itemSum){
                item.total_booking_value = parseFloat(item.booking_unit_price * item.booking_qty).toFixed(2)
                itemSum.total_req_value = item.total_booking_value;
                this.summaryCalChange();
            },
            changeSinGarmentQty(item, itemSum){
                if(parseInt(item.booking_gatments_qty) === 0 || item.booking_gatments_qty == ''){
                    item.total_booking_consumption = 0;
                    item.booking_unit_price = 0;
                }else{
                    if(parseFloat(item.booking_gatments_qty) > parseFloat(item.garments_qty)){
                        $.notify("The garment qty can't exceed the costing garment qty!", 'error');
                        item.booking_gatments_qty = item.garments_qty;
                    }
                    if(parseFloat(item.total_booking_consumption) === 0){
                        item.total_booking_consumption = item.unit_consumption;
                    }

                    if(parseFloat(item.booking_unit_price) === 0){
                        item.booking_unit_price = item.precost_unit_price
                    }
                }
                this.changeSinConsumption(item, itemSum);
            },
            changeSinConsumption(item, itemSum){
                // if(parseFloat(item.total_booking_consumption) > parseFloat(item.unit_consumption)){
                //     $.notify("The booking consumption can't exceed the unit consumption!", 'error');
                //     item.total_booking_consumption = item.unit_consumption;
                // }
                if(item.uom === 'Gross'){
                    item.total_booking_require_qty = parseFloat((item.total_booking_consumption*item.booking_gatments_qty)/144).toFixed(2);
                }else if(item.uom === 'Dozen'){
                    item.total_booking_require_qty = parseFloat((item.total_booking_consumption*item.booking_gatments_qty)/12).toFixed(2);
                }else{
                    item.total_booking_require_qty = parseFloat(item.total_booking_consumption*item.booking_gatments_qty).toFixed(4);
                }
                item.booking_qty = item.total_booking_require_qty;
                item.total_booking_qty = item.booking_qty;
                itemSum.total_req_qty = item.booking_qty;
                this.changeSummary(item, itemSum);
            },
            changeSinPrice(item, itemSum){
                // if(parseFloat(item.booking_unit_price) > parseFloat(item.precost_unit_price)){
                //     $.notify("The booking price can't exceed the unit price!", 'error');
                //     item.booking_unit_price = item.precost_unit_price;
                // }

                item.total_booking_price = parseFloat(item.total_booking_consumption*item.booking_unit_price).toFixed(4);

                item.total_price_variation = parseFloat(item.total_price - item.total_booking_price).toFixed(4);
                this.changeSummary(item, itemSum);
            },
            changeSinQty(item, itemSum){
                // if(parseFloat(item.booking_qty) > parseFloat(item.total_booking_require_qty)){
                //     $.notify("The booking qty can't exceed the booking required qty!", 'error');
                //     item.booking_qty = item.total_booking_require_qty;
                // }
                item.total_booking_qty = item.booking_qty;
                itemSum.total_req_qty = item.booking_qty;
                this.changeSummary(item, itemSum);
            },
            totalValueChange(){
                let dif = Math.abs(this.req_value - this.cal_summary.value);
                if(dif > 1){
                    this.cal_summary.value = this.req_value;
                    $.notify("The booking value can't difference <> 1", 'error');
                }
            },
            formSubmit(){
                let flag = 0;
                if(!this.comsumptionFlag){
                    $.notify("The booking consumption can't exceed the unit consumption!", 'error');
                    flag = 1;
                }
                if(!this.garmentFlag){
                    $.notify("The garment qty can't exceed the costing garment qty!", 'error');
                    flag = 1;
                }
                if(!this.priceFlag){
                    $.notify("The booking price can't exceed the unit price!", 'error');
                    flag = 1;
                }
                if(!this.qtyFlag){
                    $.notify("The booking qty can't exceed the booking required qty!", 'error');
                    flag = 1;
                }
                let over_booking_consumption = 0;
                let over_booking_value = 0;
                let article_missing = 0;
                Object.values(this.getdata).forEach(details => {
                    Object.values(details.orderDetails).forEach(orderDeta => {
                        if(parseInt(orderDeta.orderBom.mr_material_category_mcat_id) === 1 && (orderDeta.orderBom.depends_on !== '' && parseInt(orderDeta.orderBom.depends_on) === 1))
                        {
                            if(parseFloat(orderDeta.total_book_value) > parseFloat(orderDeta.orderBom.remaining_value))
                            {
                                over_booking_value++;
                                $.notify(`The order ${orderDeta.orderBom.order_code} booking value ${parseFloat(orderDeta.total_book_value)} can't be greater then remaining value ${parseFloat(orderDeta.orderBom.remaining_value)}!`, 'error');
                            }
                            Object.values(orderDeta.orderPo).forEach(item => {
                                if(!item.art_id)
                                {
                                    article_missing++;
                                    $.notify(`The order ${orderDeta.orderBom.order_code} color ${item.color_name} article is required`,'error');
                                }
                            });
                            if(parseFloat(orderDeta.total_book_consum) > parseFloat(orderDeta.orderBom.unit_consumption))
                            {
                                over_booking_consumption++;
                                $.notify(`The order ${orderDeta.orderBom.order_code} booking consumption ${parseFloat(orderDeta.total_book_consum)} can't be greater then costing consumption ${parseFloat(orderDeta.orderBom.unit_consumption)}!`, 'error');
                            }
                        }else if (parseInt(orderDeta.orderBom.mr_material_category_mcat_id) === 1 && (orderDeta.orderBom.depends_on === '' || parseInt(orderDeta.orderBom.depends_on) === 0)){
                            if(parseFloat(orderDeta.orderBom.total_booking_value) > parseFloat(orderDeta.orderBom.remaining_value))
                            {
                                over_booking_value++;
                                $.notify(`The order ${orderDeta.orderBom.order_code} booking value ${parseFloat(orderDeta.orderBom.total_booking_value)} can't be greater then remaining value ${parseFloat(orderDeta.orderBom.remaining_value)}!`, 'error');
                            }
                            if(!orderDeta.orderBom.art_id)
                            {
                                article_missing++;
                                $.notify(`The order ${orderDeta.orderBom.order_code} article is required`,'error');
                            }
                            if(parseFloat(orderDeta.orderBom.total_booking_consumption) > parseFloat(orderDeta.orderBom.unit_consumption))
                            {
                                over_booking_consumption++;
                                $.notify(`The order ${orderDeta.orderBom.order_code} booking consumption ${parseFloat(orderDeta.orderBom.total_booking_consumption)} can't be greater then costing consumption ${parseFloat(orderDeta.orderBom.unit_consumption)}!`, 'error');
                            }


                        }
                    })
                });

                if(over_booking_value > 0)
                {
                    flag = 1;
                }
                if(article_missing > 0)
                {
                    flag = 1;
                }
                if(over_booking_consumption > 0)
                {
                    flag = 1;
                }

                if(flag === 0){
                    $('.app-loader').show();
                    this.fields.data = this.getdata;
                    this.fields.remarks = this.booking_master.remark;
                    this.fields.shipment_date = this.booking_master.delivery_date;
                    this.fields.booking_master = this.booking_master;
                    this.fields.cal_summary = this.cal_summary;
                    axios.post(this.url+'/merch/order-common-booking-update', this.fields)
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
                }

            },
        },
        mounted(){
            let self = this;
            // console.log(this.fields.supplier_id)
            setTimeout(function(){
                self.booking_supplier_id = self.fields.supplier_id;
            }, 400);
        }
    }
</script>
<style scoped>
    .form-control { line-height: 20px;}
    .fixed_making{
        height: calc(48vh);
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
    .type-active {
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
    }
    .top_fixed_area td{
        background: #e5e5e5;
        position: sticky;
        top: 47px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 1;
    }
    .table-fiexed-section thead tr th{
        background: #ceebee;
        position: -webkit-sticky;
        position: sticky;
        top: -14px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 5;
    }
</style>

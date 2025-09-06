<template>
    <div class="load-costing">
        <div class="page-content content-show table-section-content" id="booking-details">
            <div class="panel panel-info border-panel">
                <div class="panel-heading">Order Booking For - <b>{{ summary.supplier_name }}</b></div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-xs-12 col-sm-2">
                            <div class="form-group has-float-label has-required">
                                <input type="text" class="form-control" id="pi-no"
                                    placeholder="Enter PI Number..." v-model="fields.pi_no" required
                                    autocomplete="off" />
                                <label for="pi-no">PI No.</label>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-2">
                            <div class="form-group has-float-label has-required">
                                <input type="date" class="form-control" id="piDate" placeholder="PI Date"
                                    v-model="fields.pi_date" required />
                                <label for="piDate">PI Date</label>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group has-float-label has-required">
                                <v-select v-model="fields.pi_category" :options="pi_categories"
                                    placeholder="Choose PI Category..." id="pi-category"> </v-select>
                                <label for="pi-category">PI Category </label>
                            </div>
                        </div>
                        <div class="col-sm-2" style="z-index: 9999999;">
                            <div class="form-group has-float-label has-required">
                                <v-select v-model="fields.ship_mode" :options="ship_modes"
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
                            <div  class="form-group has-float-label">
                                <v-select class="select-data" v-model="fields.block_pi_id" :options="block_pi"
                                    label="pi_no" :reduce="(pi) => pi.id" @input="select_block_pi"
                                    placeholder="Choose Block PI..."></v-select>

                                <label for="block_pi"> Block PI </label>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-2">
                            <div  class="form-group has-float-label has-required">
                                <v-select v-if="summary.category_name != 'fabric' || contract_id == '' || contract_id == null" id="sales_contract" class="select-data" v-model="contract_id" :options="sales_contract" label="lc_contract_no" :reduce="(contract) => contract.id" placeholder="Choose Sales Contract..."></v-select>
                                <v-select v-else id="sales_contract" class="select-data" :value="contract_id" :options="sales_contract" label="lc_contract_no" :reduce="(contract) => contract.id" placeholder="Choose Sales Contract..." disabled></v-select>
                                <label for="sales_contract"> Sales Contract </label>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-2">
                            <div class="form-group has-float-label has-required">
                                <div  class="form-group has-float-label has-required">
                                    <v-select id="pi_type" class="select-data" v-model="fields.tt_foc_type" :options="tt_types" label="name" :reduce="(type) => type.value" placeholder="Choose PI Type..."></v-select>

                                    <label for="pi_type">PI Type</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-2">
                            <div class="form-group has-float-label">
                                <v-select id="payment_type" class="select-data" v-model="fields.tt_payment_type" :options="tt_payment_types" label="name" :reduce="(type) => type.value" placeholder="Choose PI Payment Type..."></v-select>

                                <label for="payment_type">PI Payment Type</label>
                            </div>
                        </div>
                    </div>
                    <div class="item_section">
                        <div v-for="(details, f) in getdata" :key="f">
                            <div class="panel border-1">
                                <div class="panel-body pb-0" :class="(details.depends_on === '2' || details.depends_on === '3')?'fixed_making':''">
                                    <div class='row'>
                                        <div class="col-sm-9">
                                            <div class="row" v-for="detailSingle in details.orderDetails">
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

                                                <div class='col-sm-4 pr-0'  v-if="details.depends_on !== '0' && details.depends_on !== '1'">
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
                                                <div class="col-sm-4 pr-0">
                                                    <div class="form-group has-float-label mb-3">
                                                        <input type="text" class="form-control" id="stl-no" :value="detailSingle.orderBom.stl_no" placeholder="Style No" autocomplete="off" readonly>
                                                        <label for="stl-no">Style No</label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-2">
                                                    <div class="form-group has-float-label mb-3">
                                                        <input type="text" class="form-control" id="hs_code"
                                                            v-model="details.hs_code" />
                                                        <label for="hs_code">HS Code</label>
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
                                                        <p v-if="details.depends_on === '2' || details.depends_on === '3' || details.depends_on === '5' || details.depends_on === '6'">Size</p>
                                                        <p v-if="details.depends_on === '4'">Country</p>
                                                    </th>
                                                    <template v-else>
                                                        <th class="vertical-align">Color</th>
                                                        <th class="vertical-align">Size</th>
                                                    </template>
                                                    <th class="vertical-align" width="120" v-if="details.depends_on === '0' || details.depends_on === '1'">Article</th>
                                                    <th class="vertical-align" width="120">Garments Qty</th>
                                                    <th class="vertical-align" width="120">Unit Consumption</th>
                                                    <th class="vertical-align" width="120">Unit Price</th>
                                                    <th class="vertical-align" width="120">Total Price</th>
                                                    <th class="vertical-align" width="80">Price Variation</th>
                                                    <th class="vertical-align" width="100">Required Qty</th>
                                                    <th class="vertical-align" width="140">Booking Qty</th>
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
                                                    <td class="text-right">
                                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Garments Qty"  class="number fwb">
                                                            <!-- {{ orderDeta.orderBom.garments_qty }} -->
                                                            {{ orderDeta.orderBom.depends_on === '0'?orderDeta.orderBom.gmt_qty:orderDeta.orderBom.garments_qty }}
                                                        </a>
                                                    </td>
                                                    <td class="table-success">
                                                        <input v-if="parseInt(orderDeta.orderBom.depends_on) > 0" type="number" step="any" v-model="orderDeta.orderBom.global_unit_consumption" class="form-control cursor-pointer" @input="globalChange(orderDeta, orderDeta.orderBom.global_unit_consumption, 'unit_consumption')" :placeholder="orderDeta.orderBom.unit_consumption">

                                                        <a v-else data-toggle="tooltip" data-placement="top" title="" data-original-title="Unit Consumption"  class="number fwb">
                                                            {{ orderDeta.orderBom.unit_consumption }}
                                                        </a>
                                                    </td>
                                                    <td class="table-success">
                                                        <input v-if="parseInt(orderDeta.orderBom.depends_on) > 0" type="number" step="any" v-model="orderDeta.orderBom.global_unit_price" class="form-control cursor-pointer" @input="globalChange(orderDeta, orderDeta.orderBom.global_unit_price, 'booking_unit_price')" :placeholder="orderDeta.orderBom.precost_unit_price">
                                                        <a v-else data-toggle="tooltip" data-placement="top" title="" data-original-title="Unit Price"  class="number fwb">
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
                                                    <td class="table-success">
                                                        <input v-if="parseInt(orderDeta.orderBom.depends_on) > 0" type="number" step="any" v-model="orderDeta.orderBom.global_qty" class="form-control cursor-pointer" @input="globalChange(orderDeta, orderDeta.orderBom.global_qty, 'booking_qty')">
                                                    </td>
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
                                                            <v-select v-model="orderDeta.orderBom.mr_article_id" :options="Object.values(articles)" label="art_name"
                                                                        :reduce="(art) => art.id"
                                                                        placeholder="Choose Article..."
                                                                        style="width:180px;background:white;">
                                                            </v-select>
                                                        </td>
                                                        <td class="text-right">
                                                            <!-- {{ orderDeta.orderBom.garments_qty }} -->
                                                            <input type="number" step="any" v-model="orderDeta.orderBom.garments_qty" class="form-control cursor-pointer" @input="changeSinGarmentQty(orderDeta.orderBom)">
                                                        </td>

                                                        <td class="table-warning" :class="orderDeta.orderBom.consumption_status">
                                                            <input type="number" step="any" :class="parseFloat(orderDeta.orderBom.total_booking_consumption) > parseFloat(orderDeta.orderBom.unit_consumption) ? 'text-danger' : ''" v-model="orderDeta.orderBom.total_booking_consumption" class="form-control cursor-pointer" @input="changeSinConsumption(orderDeta.orderBom)">
                                                        </td>

                                                        <td class="table-warning" :class="orderDeta.orderBom.price_status">
                                                            <input type="number" step="any" v-model="orderDeta.orderBom.booking_unit_price" class="form-control cursor-pointer" @input="changeSinPrice(orderDeta.orderBom)">
                                                        </td>
                                                        <td>{{ orderDeta.orderBom.total_booking_price }}</td>
                                                        <td>{{ orderDeta.orderBom.total_price_variation }}</td>

                                                        <td class="text-right"> {{ orderDeta.orderBom.total_booking_require_qty }}</td>
                                                        <td class="table-warning" :class="orderDeta.orderBom.qty_status">
                                                            <input type="number" step="any" v-model="orderDeta.orderBom.booking_qty" class="form-control cursor-pointer" @input="changeSinQty(orderDeta.orderBom)">
                                                        </td>

                                                        <td class="text-right"  :class="parseFloat(orderDeta.orderBom.total_booking_value) > parseFloat(orderDeta.orderBom.remaining_value) ? 'text-danger' : ''"> {{ orderDeta.orderBom.total_booking_value }}</td>
                                                    </tr>
                                                </template>
                                                <template v-if="orderDeta.orderBom.depends_on === '1'" v-for="(item,k) in orderDeta.orderPo">
                                                    <tr>
                                                        <td>
                                                            <template v-if="details.category_name == 'trims'">
                                                                <p>
                                                                    <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Garments Color"  class="number fwb nowrap">
                                                                    {{ item.color_name }}({{ item.additional_color }})
                                                                    </a>
                                                                </p>
                                                                <v-select v-model="item.clr_id" :options="Object.values(colors)" label="clr_name" :reduce="(clr) => clr.clr_id" placeholder="Choose Color..." style="width:200px;background:white;">
                                                                </v-select>    
                                                            </template>
                                                            <template v-else>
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
                                                            </template>
                                                            
                                                        </td>
                                                        <td class="text-right">
                                                            <v-select v-model="item.mr_article_id" :options="Object.values(articles)" label="art_name"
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
                                                        <td class="table-warning" :class="item.qty_status">
                                                            <input type="number" step="any" v-model="item.booking_qty" class="form-control cursor-pointer price-amount" @input="changeQty(k,orderDeta.orderPo, orderDeta.orderBom.total_booking_price, orderDeta)" :readonly="item.qty > 0?false:true">
                                                        </td>

                                                        <td class="text-right"> {{ item.booking_value }}</td>
                                                    </tr>
                                                </template>
                                                <template v-if="orderDeta.orderBom.depends_on === '3' || orderDeta.orderBom.depends_on === '5'" v-for="(po,c) in orderDeta.orderPo">
                                                    <tr class="type-active top_fixed_area">
                                                        <td>
                                                            <h4 class="capilize" >
                                                                <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Garments Color"  class="number fwb">
                                                                    {{ po.color_name }}
                                                                </a>
                                                                <a v-if="orderDeta.orderBom.depends_on === '5'" data-toggle="tooltip" data-placement="top" title="" data-original-title="PO NO"  class="number fwb">
                                                                &nbsp; &nbsp; | &nbsp; &nbsp; {{ po.po_no }}
                                                                </a>
                                                                <a v-if="po.additional_color !== null && fields.buyer_id === '68'" data-toggle="tooltip" data-placement="top" title="" data-original-title="Color Name"  class="number fwb">
                                                                &nbsp; &nbsp; | &nbsp; &nbsp; {{ po.additional_color }}
                                                                </a>
                                                            </h4>
                                                        </td>
                                                        <td>
                                                            <h4 class="capilize text-right" >
                                                                <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Garment Qty Summary"  class="number fwb">
                                                                    {{ po.po_gmt_qty }}
                                                                </a>
                                                            </h4>
                                                        </td>
                                                        <td>
                                                            <input type="number" step="any" v-model="po.po_avg_consumption" class="form-control cursor-pointer" @input="globalPoChange(orderDeta, po, po.po_avg_consumption, 'unit_consumption')" :placeholder="po.po_avg_consumption">
                                                        </td>
                                                        <td>
                                                            <input type="number" step="any" v-model="po.po_avg_price" class="form-control cursor-pointer" @input="globalPoChange(orderDeta, po, po.po_avg_price, 'booking_unit_price')" :placeholder="po.po_avg_price">
                                                        </td>
                                                        <td colspan="3"></td>
                                                        <td>
                                                            <h4 class="capilize" >
                                                                <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Qty Summary"  class="number fwb">
                                                                    {{ po.po_booking_qty }}
                                                                </a>
                                                            </h4>
                                                        </td>
                                                        <td>
                                                            <h4 class="capilize text-right" >
                                                                <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Value Summary"  class="number fwb">
                                                                    {{ po.po_booking_value }}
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
                                                                <input type="number" step="any" v-model="item.booking_consumption" class="form-control cursor-pointer" @input="changeMultiConsumption(k, orderDeta.orderPo,po.poSize, orderDeta.orderBom.unit_consumption, orderDeta)">
                                                            </td>

                                                            <td class="table-warning" :class="item.price_status">
                                                                <input type="number" step="any" v-model="item.booking_unit_price" class="form-control cursor-pointer" @input="changeMultiPrice(k, orderDeta.orderPo,po.poSize, summary.total_price, orderDeta)">
                                                            </td>
                                                            <td>{{ item.total_booking_price }}</td>
                                                            <td>{{ item.variation_unit_price }}</td>

                                                            <td class="text-right"> {{ item.booking_max_qty }}</td>
                                                            <td class="table-warning":class="item.qty_status">
                                                                <input type="number" step="any" v-model="item.booking_qty" class="form-control cursor-pointer price-amount" @input="changeMultiQty(k, orderDeta.orderPo,po.poSize, orderDeta.orderBom.total_booking_price, orderDeta)" @focus="changeMultiQty(k, orderDeta.orderPo,po.poSize, orderDeta.orderBom.total_booking_price, orderDeta)">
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
                                                        <td>{{ item.variation_unit_price }}</td>

                                                        <td class="text-right"> {{ item.booking_max_qty }}</td>
                                                        <td class="table-warning":class="item.qty_status">
                                                            <input type="number" step="any" v-model="item.booking_qty" class="form-control cursor-pointer price-amount" @input="changeQty(k,orderDeta.poSize, orderDeta.orderBom.total_booking_price, orderDeta)" @focus="changeQty(k,orderDeta.poSize, orderDeta.orderBom.total_booking_price, orderDeta)">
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
                                                            <input type="number" step="any" v-model="item.booking_qty" class="form-control cursor-pointer price-amount" @input="changeQty(k,orderDeta.orderPo, orderDeta.orderBom.total_booking_price, orderDeta)">
                                                        </td>

                                                        <td class="text-right"> {{ item.booking_value }}</td>
                                                        <td v-if="details.item_name === 'Carton' && details.depends_on === '4'" class="text-right">
                                                            <v-select v-model="item.carton_type_id" :options="fields.carton_types" label="type" :reduce="type=>type.id" placeholder="Choose Carton Type">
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
                                                    <td class="tsticky-bottom" :colspan="orderDeta.orderBom.depends_on == '1' ? 2  : 1"><h4 class="capilize fwb">Total</h4></td>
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
                        </div>

                    </div>
                    <div class="panel panel-info border-panel">
                        <div class="panel-body">
                            <div class='row'>
                                <div class='col-xs-12 col-sm-4'>
                                    <div class="form-group has-float-label mb-0">
                                        <textarea v-model="fields.remarks" id="remarks" class="form-control" rows="2"></textarea>
                                        <label for="remarks">Remarks</label>
                                    </div>
                                </div>
                                <div class='col-sm-2 pr-0'>
                                    <div class="form-group has-float-label has-required mb-0">
                                        <input type="number" step="any" class="form-control" id="total-garments" placeholder="Total Garments Qty" v-model="cal_summary.garment_qty" required readonly>
                                        <label for="total-garments"> Total Garments</label>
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
                                <div class='col-sm-2 pr-0' v-if="fields.block_pi_id">
                                    <div class="form-group has-float-label mb-0">
                                        <input type="number" step="any" class="form-control" :class="fields.block_remaining_value<0?'bg-danger':''" id="total-value"
                                               placeholder="Total Value" v-model="fields.block_remaining_value" readonly>
                                        <label for="total-value"> Block Remaining Value</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class='col-xs-12 col-sm-12 pr0'>
                                    <div class="submit-invoice invoice-save-btn pull-right">
                                        <h5 v-if="fields.tt_foc_type > 0" class="text-danger text-right d-inline">This PI reviews top management, because the PI type is {{ fields.tt_foc_type == '1'?'TT':'RTGS' }}.  </h5>
                                        <button type="button" class="btn btn-outline-success" @click="formSubmit()"> <i class="fa fa-save"></i> Save</button>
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
        name: "ManualBookingDetails",
        data() {
            return {
                url: window.location.origin,
                booking_supplier_id : '',
                garmentFlag: true,
                comsumptionFlag: true,
                priceFlag: true,
                qtyFlag: true,
                attachments:"",
                total_qty: 0,
                total_value: 0,
                req_value: 0,
                cal_summary: {
                    qty: 0,
                    value: 0,
                    garment_qty: 0
                },
                block_pi:[],
                sales_contract:[],
                contract_id: null,
                tt_types:[{name:'Regular',value:0},{name:'TT',value:1},{name:'RTGS',value:3}],
                tt_payment_types:[{name:'No',value:0},{name:'Yes',value:1}],
            }
        },
        props:['getdata', 'summary', 'fields', 'suppliers', 'pi_categories', 'ship_modes','articles', 'colors'],
        created(){
            setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
            // this.fields.tt_foc_type = 0;
            // this.fields.tt_payment_type = 0;
            setTimeout(function(){
                $('html, body').animate({
                    scrollTop: $("#booking-details").offset().top
                }, 2000);
            }, 400);
            this.summary.total_price = parseFloat(this.summary.unit_consumption * this.summary.precost_unit_price).toFixed(4);
            this.fields.pi_category = this.summary.pi_category;
            setTimeout(() => this.summaryChangeData(), 500);

            axios.get("/merch/get_block_pi/", {
                    params: {
                      buyer_id: this.fields.buyer_id
                    }
                })
                .then((response) => {
                    if (response.data.type === "success") {
                        this.block_pi = Object.values(response.data.block_pi);
                        this.sales_contract = Object.values(response.data.sales_contract);
                    } else {
                        this.block_pi = [];
                        this.sales_contract = [];
                    }
                });
            this.summaryCalChange();
        },
        methods:{
            select_block_pi() {
                if (this.fields.block_pi_id) {
                    const select_block_data = this.block_pi.find(({ id }) => id === this.fields.block_pi_id);
                    if(select_block_data){
                        this.fields.block_remaining_value = parseFloat(select_block_data.block_remaining_value ?? 0) - parseFloat(isNaN(this.cal_summary.value) ? 0 : this.cal_summary.value);
                    }else{
                        this.fields.block_remaining_value = 0;
                    }
                }
            },
            fileChange(e){
                this.attachments = e.target.files[0];
            },
            summaryChangeData(){
                $(".price-amount").each(function(index, el) {
                    $(this).focus();
                    return false;
                });
            },
            summaryCalChange(){
                let totalVa = 0;
                let totalQty = 0;
                let garmentQty = 0;
                let contract_id = '';
                $.each(this.getdata, function(index, details){
                    contract_id = details.sales_contract_id;
                    $.each(details.orderDetails, function(index1, orderDeta) {
                        if(parseInt(orderDeta.orderBom.depends_on) > 0){
                            totalVa += parseFloat(orderDeta.total_book_value);
                            totalQty += parseFloat(orderDeta.total_book_req_qty);
                            garmentQty += parseFloat(orderDeta.total_garments);
                        }else{
                            totalVa += parseFloat(orderDeta.orderBom.total_booking_value);
                            totalQty += parseFloat(orderDeta.orderBom.booking_qty);
                            garmentQty += parseFloat(orderDeta.orderBom.garments_qty);
                        }
                    });
                });
                this.cal_summary.qty = parseFloat(totalQty);
                this.cal_summary.value = parseFloat(totalVa).toFixed(2);
                this.req_value = this.cal_summary.value;
                this.cal_summary.garment_qty = parseInt(garmentQty);
                this.contract_id = contract_id;
                this.select_block_pi();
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
                        if(parseInt(val.booking_consumption) === 0){
                            val.booking_consumption = itemSum.orderBom.unit_consumption;
                        }

                        if(parseInt(val.booking_unit_price) === 0){
                            val.booking_unit_price = itemSum.orderBom.precost_unit_price
                        }
                    }
                });
                itemSum.total_garments = garmentQty;
                /*if(parseFloat(garmentQty) > parseFloat(req)){
                    $.notify("The garment qty can't exceed the costing garment qty!", 'error');
                    this.garmentFlag = false;
                    item.garment_qty_status = 'table-danger';
                }else{
                    this.garmentFlag = true;
                    $.each(items, function(index, val){
                        val.garment_qty_status = 'table-warning';
                    });
                }*/
                this.changeConsumption(key, items, req, itemSum);
                // this.summaryCalChange();
            },
            changeConsumption(key, items, req, itemSum){
                // console.log(key, items, itemSum)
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
                            return false;
                        }
                    });
                }
                let total = 0;
                let bookingConsum = 0;
                let bookingMaxQty = 0;
                let bookingValue = 0;
                let totalPrice = 0;
                let itemCount = 0;

                $.each(items, function(index, val){
                    if(val.booking_consumption !== ''){
                        val.booking_qty = Math.round(val.booking_max_qty);
                        val.total_booking_price = parseFloat(val.booking_unit_price*val.booking_consumption).toFixed(4);
                        val.variation_unit_price = parseFloat(itemSum.orderBom.precost_unit_price - val.booking_unit_price).toFixed(4);
                        val.booking_value = parseFloat(val.booking_unit_price*val.booking_qty).toFixed(4);

                        bookingMaxQty += parseFloat(val.booking_max_qty);
                        bookingValue += parseFloat(val.booking_value);
                        if(parseFloat(val.booking_qty) > 0 && parseFloat(val.qty) > 0){
                            total += parseFloat(parseFloat(val.booking_consumption).toFixed(4));
                            totalPrice += parseFloat(val.total_booking_price);
                            itemCount += 1;
                        }
                    }
                });
                if(parseFloat(total) > 0){
                    itemSum.total_book_consum = parseFloat(parseFloat(total)/itemCount).toFixed(4);
                }
                /*if(parseFloat(itemSum.total_book_consum) > parseFloat(req)){
                    $.notify("The booking consumption can't exceed the unit consumption!", 'error');
                    this.comsumptionFlag = false;
                    item.consumption_status = 'table-danger';
                }else{
                    this.comsumptionFlag = true;
                    $.each(items, function(index, val){
                        val.consumption_status = 'table-warning';
                    });
                }*/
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
            changePrice(key, items, req, itemSum){
                let item = items[key];
                let total = 0;
                let bookingValue = 0;
                let totalPrice = 0;
                let itemCount = 0;
                $.each(items, function(index, val){
                    if(val.booking_unit_price !== ''){
                        val.total_booking_price = parseFloat(val.booking_unit_price*val.booking_consumption).toFixed(4);
                        val.variation_unit_price = parseFloat(itemSum.orderBom.precost_unit_price - val.booking_unit_price).toFixed(4);
                        val.booking_value = parseFloat(val.booking_unit_price*val.booking_qty).toFixed(4);

                        bookingValue += parseFloat(val.booking_value);
                        if(parseFloat(val.booking_qty) > 0 && parseFloat(val.qty) > 0){
                            total += parseFloat(parseFloat(val.booking_unit_price).toFixed(4));
                            totalPrice += parseFloat(val.total_booking_price);
                            itemCount += 1;
                        }
                    }
                });

                if(parseFloat(totalPrice) > 0){
                    itemSum.total_book_price = parseFloat(parseFloat(totalPrice)/itemCount).toFixed(4);
                    itemSum.total_price_varia = parseFloat(itemSum.orderBom.total_price-itemSum.total_book_price).toFixed(4);
                }
                /*if(parseFloat(itemSum.total_book_price) > parseFloat(req)){
                    $.notify("The booking price can't exceed the unit price!", 'error');
                    this.priceFlag = false;
                    item.price_status = 'table-danger';
                }else{
                    this.priceFlag = true;
                    $.each(items, function(index, val){
                        val.price_status = 'table-warning';
                    });
                }*/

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
            changeQty(key, items, req, itemSum){
                let item = items[key];
                /*if(parseFloat(item.booking_qty) > parseFloat(item.booking_max_qty)){
                    $.notify("The booking qty can't exceed the booking required qty!", 'error');
                    item.booking_qty = item.booking_max_qty;
                }*/
                item.booking_value = parseFloat(item.booking_unit_price*item.booking_qty).toFixed(4);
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
                this.summaryCalChange();
            },
            changeMultiConsumption(key, multiItems, items, req, itemSum){
                // console.log(key, items)
                let item = items[key];
                let self = this;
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
                let subQty = 0;
                let subValue = 0;
                $.each(multiItems, function(i, mitem){
                    subQty = 0;
                    subValue = 0;
                    $.each(mitem.poSize, function(index, val){
                        if(val.booking_consumption !== ''){
                            itemCount += 1;
                            total += parseFloat(parseFloat(val.booking_consumption).toFixed(4));
                            totalPrice += parseFloat(val.total_booking_price);
                            bookingMaxQty += parseFloat(val.booking_max_qty);
                            bookingValue += parseFloat(val.booking_value);
                            subQty += Math.round(val.booking_qty);
                            subValue += parseFloat(val.booking_value);
                        }
                    });
                    mitem.po_booking_qty = subQty;
                    mitem.po_booking_value = parseFloat(subValue).toFixed(2);
                });
                if(parseFloat(total) > 0){
                    itemSum.total_book_consum = parseFloat(parseFloat(total)/itemCount).toFixed(4);
                }
                /*if(parseFloat(itemSum.total_book_consum) > parseFloat(req)){
                    $.notify("The booking consumption can't exceed the unit consumption!", 'error');
                    this.comsumptionFlag = false;
                    item.consumption_status = 'table-danger';
                }else{
                    this.comsumptionFlag = true;
                    $.each(multiItems, function(i, mitem){
                        $.each(mitem.poSize, function(index, val){
                            val.consumption_status = 'table-warning';
                        });
                    });
                }*/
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
                    itemSum.total_book_value = parseFloat(bookingValue).toFixed(2);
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
                let subValue = 0;
                $.each(multiItems, function(i, mitem){
                    subValue = 0;
                    $.each(mitem.poSize, function(index, val){
                        if(val.booking_unit_price !== ''){
                            itemCount += 1;
                            val.total_booking_price = parseFloat(val.booking_unit_price*val.booking_consumption).toFixed(4);
                            val.variation_unit_price = parseFloat(itemSum.orderBom.precost_unit_price - val.booking_unit_price).toFixed(4);
                            val.booking_value = parseFloat(val.booking_unit_price*val.booking_qty).toFixed(4);
                            total += parseFloat(parseFloat(val.booking_unit_price).toFixed(4));
                            totalPrice += parseFloat(val.total_booking_price);
                            bookingValue += parseFloat(val.booking_value);
                            subValue += parseFloat(val.booking_value);
                        }
                    });
                    mitem.po_booking_value = parseFloat(subValue).toFixed(2);
                });
                if(parseFloat(totalPrice) > 0){
                    itemSum.total_book_price = parseFloat(parseFloat(totalPrice)/itemCount).toFixed(4);
                    itemSum.total_price_varia = parseFloat(itemSum.orderBom.total_price-itemSum.total_book_price).toFixed(4);
                }
                /*if(parseFloat(itemSum.total_book_price) > parseFloat(req)){
                    $.notify("The booking price can't exceed the unit price!", 'error');
                    this.priceFlag = false;
                    item.price_status = 'table-danger';
                }else{
                    this.priceFlag = true;
                    $.each(multiItems, function(i, mitem){
                        $.each(mitem.poSize, function(index, val){
                            val.price_status = 'table-warning';
                        });
                    });
                }*/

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
                /*if(parseFloat(item.booking_qty) > parseFloat(item.booking_max_qty)){
                    $.notify("The booking qty can't exceed the booking required qty!", 'error');
                    item.booking_qty = item.booking_max_qty;
                }*/
                item.booking_value = parseFloat(item.booking_unit_price*item.booking_qty).toFixed(4);
                let bookingQty = 0;
                let bookingMaxQty = 0;
                let bookingValue = 0;
                let self = this;
                let subQty = 0;
                let subValue = 0;
                $.each(multiItems, function(i, mitem){
                    subQty = 0;
                    subValue = 0;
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
                            subQty += Math.round(val.booking_qty);
                            bookingValue += parseFloat(val.booking_value);
                            subValue += parseFloat(val.booking_value);
                        }
                    });
                    mitem.po_booking_qty = subQty;
                    mitem.po_booking_value = parseFloat(subValue).toFixed(2);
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
            changeSummary(item){
                item.total_booking_value = parseFloat(item.booking_unit_price * item.booking_qty).toFixed(2)
                this.summaryCalChange();
            },
            changeSinGarmentQty(item){
                if(parseInt(item.garments_qty) === 0 || item.garments_qty == ''){
                    item.total_booking_consumption = 0;
                    item.booking_unit_price = 0;
                }else{
                    if(parseFloat(item.garments_qty) > parseFloat(item.gmt_qty)){
                        $.notify("The garment qty can't exceed the costing garment qty!", 'error');
                        item.garments_qty = item.gmt_qty;
                    }
                    if(parseFloat(item.total_booking_consumption) === 0){
                        item.total_booking_consumption = item.unit_consumption;
                    }

                    if(parseFloat(item.booking_unit_price) === 0){
                        item.booking_unit_price = item.precost_unit_price
                    }
                }
                this.changeSinConsumption(item);
            },
            changeSinConsumption(item){
                /*if(parseFloat(item.total_booking_consumption) > parseFloat(item.unit_consumption)){
                    $.notify("The booking consumption can't exceed the unit consumption!", 'error');
                    item.total_booking_consumption = item.unit_consumption;
                }*/

                if(item.uom === 'Gross'){
                    item.total_booking_require_qty = parseFloat((item.total_booking_consumption*item.garments_qty)/144).toFixed(2);
                }else if(item.uom === 'Dozen'){
                    item.total_booking_require_qty = parseFloat((item.total_booking_consumption*item.garments_qty)/12).toFixed(2);
                }else{
                    item.total_booking_require_qty = parseFloat(item.total_booking_consumption*item.garments_qty).toFixed(4);
                }
                item.booking_qty = item.total_booking_require_qty;
                this.changeSummary(item);
            },
            changeSinPrice(item){
                /*if(parseFloat(item.booking_unit_price) > parseFloat(item.precost_unit_price)){
                    $.notify("The booking price can't exceed the unit price!", 'error');
                    item.booking_unit_price = item.precost_unit_price;
                }*/

                item.total_booking_price = parseFloat(item.total_booking_consumption*item.booking_unit_price).toFixed(4);

                item.total_price_variation = parseFloat(item.total_price - item.total_booking_price).toFixed(4);
                this.changeSummary(item);
            },
            changeSinQty(item){
                /*if(parseFloat(item.booking_qty) > parseFloat(item.total_booking_require_qty)){
                    $.notify("The booking qty can't exceed the booking required qty!", 'error');
                    item.booking_qty = Math.round(item.total_booking_require_qty);
                }*/
                this.changeSummary(item);
            },
            totalValueChange(){
                let dif = Math.abs(this.req_value - this.cal_summary.value);
                if(dif > 1){
                    this.cal_summary.value = this.req_value;
                    $.notify("The PI value can't difference <> 1", 'error');
                }
            },
            globalChange(orderDeta, setValue, col){
                let self = this;
                if(setValue === '' || setValue === null){
                    setValue = 0;
                }
                let depends_on = parseInt(orderDeta.orderBom.depends_on);
                let poData = orderDeta.orderPo;
                if([2,6].includes(depends_on)){
                    poData = orderDeta.poSize;
                }
                if([1,2,4,6].includes(depends_on)){
                    poData.forEach((val, key) => {
                        if(col == 'unit_consumption'){
                            val.booking_consumption = setValue;
                            this.changeConsumption(key,poData, orderDeta.orderBom.unit_consumption, orderDeta)
                        }else if(col == 'booking_unit_price'){
                            val.booking_unit_price = setValue;
                            this.changePrice(key,poData, orderDeta.orderBom.total_price, orderDeta)
                        }else if(col == 'booking_qty'){
                            val.booking_qty = setValue;
                            this.changeQty(key,poData, orderDeta.orderBom.total_booking_price, orderDeta)
                        }
                    });
                }else if([3,5].includes(depends_on)){
                    $.each(poData, function(i, po){
                        if(col == 'unit_consumption'){
                            po.po_avg_consumption = setValue;
                        }else if(col == 'booking_unit_price'){
                            po.po_avg_price = setValue;
                        }
                        $.each(po.poSize, function(key, val){
                            // console.log(key, val, orderDeta.orderPo,po.poSize, orderDeta.orderBom.unit_consumption, orderDeta);
                            if(col == 'unit_consumption'){
                                val.booking_consumption = setValue;
                                self.changeMultiConsumption(key, orderDeta.orderPo,po.poSize, orderDeta.orderBom.unit_consumption, orderDeta)
                            }else if(col == 'booking_unit_price'){
                                val.booking_unit_price = setValue;
                                self.changeMultiPrice(key, orderDeta.orderPo,po.poSize, orderDeta.orderBom.total_price, orderDeta)
                            }else if(col == 'booking_qty'){
                                val.booking_qty = setValue;
                                self.changeMultiQty(key, orderDeta.orderPo,po.poSize, orderDeta.orderBom.total_booking_price, orderDeta)
                            }
                        });
                    });
                }
            },
            globalPoChange(orderDeta, po, setValue, col){
                let self = this;
                if(setValue === '' || setValue === null){
                    setValue = 0;
                }
                let depends_on = parseInt(orderDeta.orderBom.depends_on);
                if([3,5].includes(depends_on)){
                    $.each(po.poSize, function(key, val){
                        if(col == 'unit_consumption'){
                            val.booking_consumption = setValue;
                            self.changeMultiConsumption(key, orderDeta.orderPo,po.poSize, orderDeta.orderBom.unit_consumption, orderDeta)
                        }else if(col == 'booking_unit_price'){
                            val.booking_unit_price = setValue;
                            self.changeMultiPrice(key, orderDeta.orderPo,po.poSize, orderDeta.orderBom.total_price, orderDeta)
                        }
                    });
                }
            },
            formSubmit(){
                let flag = 0;
                this.fields.contract_id = this.contract_id;
                if(!this.comsumptionFlag){
                    $.notify("The pi consumption can't exceed the unit consumption!", 'error');
                    flag = 1;
                }
                if(!this.garmentFlag){
                    $.notify("The garment qty can't exceed the costing garment qty!", 'error');
                    flag = 1;
                }
                if(!this.priceFlag){
                    $.notify("The pi price can't exceed the unit price!", 'error');
                    flag = 1;
                }
                if(!this.qtyFlag){
                    $.notify("The pi qty can't exceed the booking required qty!", 'error');
                    flag = 1;
                }
                if (this.fields.block_pi_id && this.fields.block_remaining_value<0) {
                    $.notify("The Block Remaining Value can't less than Zero!", 'error');
                    flag = 1;
                }
                if (this.fields.contract_id ==null) {
                    $.notify("The Sales Contract is Required!", 'error');
                    flag = 1;
                }
                if(parseFloat(this.cal_summary.qty) == 0){
                    $.notify("The booking qty can't zero!", 'error');
                    flag = 1;
                }
                if(parseFloat(this.cal_summary.value) == 0){
                    $.notify("The booking value can't zero!", 'error');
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
                                if(!item.mr_article_id)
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
                            if(!orderDeta.orderBom.mr_article_id)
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
                if(over_booking_value > 0 || over_booking_consumption > 0){
                    if(this.fields.remarks != ''){
                        flag = 0;
                    }
                }
                if(flag === 0){
                    $('.app-loader').show();
                    let formData = new FormData();
                    let files = this.attachments;
                    formData.append("files", files);
                    const config = { headers: { "Content-Type": "multipart/form-data" } };
                    this.fields.pi_details = this.singleBom;
                    this.fields.data = this.getdata;
                    this.fields.cal_summary = this.cal_summary;
                    this.fields.booking_master  = this.booking_master;
                    formData.append("fields", JSON.stringify(this.fields));

                    axios.post(this.url+'/merch/manual-pi-common-store', formData, config)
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
            // setTimeout(function(){
            //     self.booking_supplier_id = self.fields.supplier_id;
            // }, 400);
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
        top: 46px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 1;
    }
    .table-fiexed-section thead tr th{
        background: #ceebee;
        position: -webkit-sticky;
        position: sticky;
        top: -16px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 5;
    }
</style>

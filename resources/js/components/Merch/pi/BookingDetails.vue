<template>
    <div class="load-costing">
        <div class="page-content content-show table-section-content" id="booking-details">
            <div class="panel panel-info border-panel">
                <div class="panel-heading">PI Details For - {{ booking_master.supplier }}<b></b></div>
                <div class="panel-body pb-0">
                    <div class="row">
                        <div class="col-xs-12 col-sm-2 pr-0">
                            <div class="form-group has-float-label has-required">
                                <input type="text" class="form-control" id="pi-no"
                                       @keydown.space.prevent
                                       placeholder="Enter PI Number..." v-model="inputs.pi_no" required
                                       autocomplete="off"/>
                                <label for="pi-no">PI No.</label>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-2 pr-0">
                            <div class="form-group has-float-label has-required">
                                <input type="date" class="form-control" id="piDate" placeholder="PI Date"
                                       v-model="inputs.pi_date" required/>
                                <label for="piDate">PI Date</label>
                            </div>
                        </div>
                        <div class="col-sm-2 pr-0">
                            <div class="form-group has-float-label has-required">
                                <v-select v-model="inputs.pi_category" :options="pi_categories"
                                          placeholder="Choose PI Category..." id="pi-category"></v-select>
                                <label for="pi-category">PI Category </label>
                            </div>
                        </div>
                        <div class="col-sm-2 pr-0">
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
                            <div  class="form-group has-float-label has-required">
                                <v-select id="sales_contract" class="select-data" v-model="contract_id" :options="sales_contract" label="lc_contract_no" :reduce="(contract) => contract.id" placeholder="Choose Sales Contract..."></v-select>

                                <label for="sales_contract"> Sales Contract </label>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-2">
                            <div class="form-group has-float-label mb-0">
                                <input type="file" class="form-control" id="pi-file" placeholder="PI file"
                                       @change="fileChange"/>
                                <label for="pi-file">PI Upload</label>
                            </div>
                        </div>
                        <!-- <div class="col-xs-12 col-sm-2">
                            <div class="form-group has-float-label mb-0">
                                <input type="text" class="form-control" id="hs_code"
                                    v-model="inputs.hs_code" />
                                <label for="hs_code">HS Code</label>
                            </div>
                        </div> -->
                    </div>
                    <div class="row">
                        <div class="col-2 pr-0">
                            <div class="form-group has-float-label has-required">
                                <v-select v-model="booking_master.unit_id" :options="units"
                                label="hr_unit_short_name" :reduce="unit=>unit.hr_unit_id"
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
                        <div class="col-xs-12 col-sm-2">
                            <div class="form-group has-float-label">
                                <input type="date" class="form-control" id="last_shipment_date" placeholder="Last Shipment Date" v-model="inputs.last_shipment_date"/>
                                <label for="last_shipment_date">Last Shipment Date</label>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-2">
                            <div  class="form-group has-float-label">
                                <v-select class="select-data" v-model="inputs.block_pi_id" :options="block_pi"
                                    label="pi_no" :reduce="(pi) => pi.id" @input="select_block_pi"
                                    placeholder="Choose Block PI..."></v-select>

                                <label for="block_pi"> Block PI </label>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-2 pr-0">
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="booking_master.booking_supplier_id" :options="suppliers"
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
                            <div class="form-group has-float-label has-required">
                                <div  class="form-group has-float-label has-required">
                                    <v-select id="tt_type" class="select-data" v-model="inputs.tt_foc_type" :options="tt_types" label="name" :reduce="(type) => type.value" placeholder="Choose PI Type..."></v-select>

                                    <label for="tt_type">PI Type</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-2">
                            <div class="form-group has-float-label">
                                <v-select id="payment_type" class="select-data" v-model="inputs.tt_payment_type" :options="tt_payment_types" label="name" :reduce="(type) => type.value" placeholder="Choose PI Payment Type..."></v-select>

                                <label for="payment_type">PI Payment Type</label>
                            </div>
                        </div>
                    </div>
                    <div class="item_section">
                        <div v-for="(details, f) in getdata" :key="f">
                            <div class="border-1 panel" :class="details.sales_contract_id ==='' || details.sales_contract_id === null || details.costing_status != '1'?' panel-danger':''">
                                <div class="panel-body pb-0"
                                     :class="(details.depends_on === '2' || details.depends_on === '6' || details.depends_on === '3' || details.depends_on === '5')?'fixed_making':''">
                                    <div class='row'>
                                        <div class="col-sm-9">
                                            <div class="row" v-for="detailSingle in details.orderDetails">
                                                <div class='col-xs-12 col-sm-2 pr-0'>
                                                    <div class="form-group has-float-label">
                                                        <input type="text" class="form-control" id="style-no"
                                                               :value="detailSingle.orderBom.stl_no"
                                                               placeholder="Style No" autocomplete="off" readonly>
                                                        <label for="style-no">Style No </label>
                                                    </div>
                                                </div>
                                                <div class='col-xs-12 col-sm-2 pr-0'>
                                                    <div class="form-group has-float-label">
                                                        <input type="text" class="form-control" id="order-no"
                                                               :value="detailSingle.orderBom.order_code"
                                                               placeholder="Order No" autocomplete="off" readonly>
                                                        <label for="order-no">Order No</label>
                                                    </div>
                                                </div>
                                                <div class='col-xs-12 col-sm-2 pr-0'>
                                                    <div class="form-group has-float-label">
                                                        <input type="text" class="form-control" id="item-name"
                                                               :value="detailSingle.orderBom.item_name"
                                                               placeholder="Item Name" readonly>
                                                        <label for="item-name">Item Name</label>
                                                    </div>
                                                </div>

                                                <div class='col-sm-2 pr-0' v-if="details.depends_on !== '0' && details.depends_on !== '1'">
                                                    <div class="form-group has-float-label">
                                                        <input type="text" class="form-control" id="article"
                                                               :value="detailSingle.orderBom.article_name"
                                                               placeholder="Article" readonly>
                                                        <label for="article">Article </label>
                                                    </div>
                                                </div>
                                                <div class='col-xs-12 col-sm-2 pr-0'>
                                                    <div class="form-group has-float-label">
                                                        <input type="text" class="form-control" id="uom"
                                                               :value="detailSingle.orderBom.uom" placeholder="UOM"
                                                               autocomplete="off" readonly>
                                                        <label for="uom">UOM</label>
                                                    </div>
                                                </div>

                                                <div class='col-xs-12 col-sm-2 pr-0'>
                                                    <div class="form-group has-float-label"
                                                         v-if="detailSingle.orderBom.mr_material_category_mcat_id === '1'">
                                                        <input type="text" class="form-control" id="width"
                                                               :value="detailSingle.orderBom.size" placeholder="Width"
                                                               autocomplete="off" readonly>
                                                        <label for="width">Width</label>
                                                    </div>
                                                </div>

                                            </div>

                                        </div>
                                        <div class="col-sm-3">
                                            <!-- <div class='pr0'>
                                                <div class="form-group has-float-label">
                                                    <textarea v-model="details.item_description" id="description" class="form-control" rows="3"></textarea>
                                                    <label for="description">Item Description</label>
                                                </div>
                                            </div> -->

                                            <div class="form-group has-float-label mb-0">
                                                <input type="text" class="form-control" id="hs_code"
                                                       v-model="details.hs_code" autocomplete="off"/>
                                                <label for="hs_code">HS Code</label>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row ">
                                        <table
                                            class="table table-bordered table-hover table-fixed table-head table-fiexed-section "
                                            id="itemList">
                                            <thead class="top_fixed_area">

                                            <tr class="text-center active ">
                                                <th class="vertical-align" v-if="details.depends_on !== '0' && details.depends_on !== ''">
                                                    <p v-if="details.depends_on === '1' || details.depends_on === '3' || details.depends_on === '5'">
                                                        Color</p>
                                                    <p v-if="details.depends_on === '2' || details.depends_on === '6' || details.depends_on === '3' || details.depends_on === '5'">
                                                        Size</p>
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
                                                <!-- <th class="vertical-align" width="80">Price Variation</th> -->
                                                <th class="vertical-align" width="100">Booking Qty</th>
                                                <th class="vertical-align" width="140">PI Qty</th>
                                                <th class="vertical-align" width="120">Required Value</th>
                                                <th v-if="details.item_name === 'Carton' && details.depends_on === '4'"
                                                    class="vertical-align" width="120">Carton Type
                                                </th>
                                            </tr>
                                            </thead>
                                            <tbody class="xyz-body " v-for="orderDeta in details.orderDetails">
                                            <tr class="type-active">
                                                <td v-if="orderDeta.orderBom.depends_on === '' || orderDeta.orderBom.depends_on === '0'"
                                                    colspan="3"></td>
                                                <td v-else colspan="2"></td>
                                                <td>
                                                    <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Garments Qty"  class="number fwb text-right">
                                                        {{ orderDeta.orderBom.garments_qty }}
                                                    </a>
                                                </td>
                                                <td>
                                                    <a data-toggle="tooltip" data-placement="top" title=""
                                                       data-original-title="Booking Consumption" class="number fwb">
                                                        {{ orderDeta.orderBom.depends_on === '' || orderDeta.orderBom.depends_on === '0' ? orderDeta.orderBom.total_booking_consumption : orderDeta.total_book_consum }}
                                                    </a>
                                                </td>
                                                <td>
                                                    <a data-toggle="tooltip" data-placement="top" title=""
                                                       data-original-title="Booking Price" class="number fwb">
                                                        {{ orderDeta.total_book_unit_price }}
                                                    </a>
                                                </td>
                                                <td>
                                                    <a data-toggle="tooltip" data-placement="top" title=""
                                                       data-original-title="Total Booking Price" class="number fwb">
                                                        {{ orderDeta.total_book_price }}
                                                    </a>
                                                </td>
                                                <!-- <td></td> -->
                                                <td class="text-right">
                                                    <!-- <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Requied Quantity"  class="number fwb">
                                                        {{ Math.round(orderDeta.orderBom.precost_req_qty) }}
                                                    </a> -->
                                                </td>
                                                <td></td>
                                                <td class="text-right">
                                                    <a data-toggle="tooltip" data-placement="top" title=""
                                                       data-original-title="Requied Value" class="number fwb">
                                                        {{ orderDeta.orderBom.depends_on == '0' || orderDeta.orderBom.depends_on == '' ? orderDeta.total_req_value : orderDeta.total_book_value }}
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
                                                        <input type="number" step="any" v-model="orderDeta.orderBom.booking_gatments_qty" class="form-control cursor-pointer" @input="changeSinGarmentQty(orderDeta.orderBom)">
                                                    </td>

                                                    <td class="table-warning"
                                                        :class="orderDeta.orderBom.consumption_status">
                                                        <input type="number" step="any" :class="parseFloat(orderDeta.orderBom.total_pi_consumption) > parseFloat(orderDeta.orderBom.total_booking_consumption) ? 'text-danger' : ''"
                                                               v-model="orderDeta.orderBom.total_pi_consumption"
                                                               class="form-control cursor-pointer"
                                                               @input="changeSinConsumption(orderDeta.orderBom)">
                                                    </td>

                                                    <td class="table-warning" :class="orderDeta.orderBom.price_status">
                                                        <input type="number" step="any"
                                                               v-model="orderDeta.orderBom.pi_unit_price"
                                                               class="form-control cursor-pointer"
                                                               @input="changeSinPrice(orderDeta.orderBom)">
                                                    </td>
                                                    <td>{{ orderDeta.orderBom.total_pi_price }}</td>
                                                    <!-- <td>{{ orderDeta.orderBom.total_price_variation }}</td> -->

                                                    <td class="text-right">
                                                        {{ orderDeta.orderBom.total_booking_require_qty }}
                                                    </td>
                                                    <td class="table-warning" :class="orderDeta.orderBom.qty_status">
                                                        <input type="number" step="any"
                                                               v-model="orderDeta.orderBom.booking_qty"
                                                               class="form-control cursor-pointer"
                                                               @input="changeSinQty(orderDeta.orderBom)">
                                                    </td>

                                                    <td class="text-right" :class="parseFloat(orderDeta.orderBom.booking_value) > parseFloat(orderDeta.total_req_value) ? 'text-danger' : ''"> {{ orderDeta.orderBom.booking_value }}</td>
                                                </tr>
                                            </template>
                                            <template v-if="orderDeta.orderBom.depends_on === '1'"
                                                      v-for="(item,k) in orderDeta.orderPo">
                                                <tr>
                                                    <td>
                                                        <p>
                                                            <a data-toggle="tooltip" data-placement="top" title=""
                                                               data-original-title="Garments Color" class="number fwb">
                                                                {{ item.color_name }}
                                                            </a>
                                                        </p>
                                                        <p>
                                                            <a v-if="item.remarks !== null && inputs.buyer_id === '68'"
                                                               data-toggle="tooltip" data-placement="top" title=""
                                                               data-original-title="PC9" class="number fwb">
                                                                {{ item.remarks }} &nbsp; | &nbsp;
                                                            </a>
                                                            <a data-toggle="tooltip" data-placement="top" title=""
                                                               data-original-title="Color Name" class="number fwb">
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
                                                    <td class="text-right">
                                                        <!-- {{ item.qty }} -->
                                                        <input type="number" step="any" v-model="item.qty" class="form-control cursor-pointer" @input="changeGarmentQty(k,orderDeta.orderPo, orderDeta.orderBom.garments_qty, orderDeta)">
                                                    </td>

                                                    <td class="table-warning" :class="item.consumption_status">
                                                        <input type="number" step="any"
                                                               v-model="item.booking_consumption"
                                                               class="form-control cursor-pointer"
                                                               @input="changeConsumption(k,orderDeta.orderPo, orderDeta.total_book_consum, orderDeta)">
                                                    </td>

                                                    <td class="table-warning" :class="item.price_status">
                                                        <input type="number" step="any"
                                                               v-model="item.booking_unit_price"
                                                               class="form-control cursor-pointer"
                                                               @input="changePrice(k,orderDeta.orderPo, orderDeta.total_book_price, orderDeta)">
                                                    </td>
                                                    <td>{{ item.total_booking_price }}</td>
                                                    <!-- <td>{{ item.variation_unit_price }}</td> -->

                                                    <td class="text-right"> {{ item.booking_max_qty }}</td>
                                                    <td class="table-warning" :class="item.qty_status">
                                                        <input type="number" step="any" v-model="item.booking_qty"
                                                               class="form-control cursor-pointer price-amount"
                                                               @input="changeQty(k,orderDeta.orderPo, orderDeta.orderBom.total_booking_price, orderDeta)">
                                                    </td>

                                                    <td class="text-right"> {{ item.booking_value }}</td>
                                                </tr>
                                            </template>
                                            <template
                                                v-if="orderDeta.orderBom.depends_on === '3' || orderDeta.orderBom.depends_on === '5'"
                                                v-for="(po,c) in orderDeta.orderPo">
                                                <tr class="type-active top_fixed_area">
                                                    <td colspan="6">
                                                        <h4 class="capilize">
                                                            <a data-toggle="tooltip" data-placement="top" title=""
                                                               data-original-title="Garments Color" class="number fwb">
                                                                {{ po.color_name }}
                                                            </a>
                                                            <a v-if="orderDeta.orderBom.depends_on === '5'" data-toggle="tooltip" data-placement="top" title="" data-original-title="PO NO"  class="number fwb">
                                                                &nbsp; &nbsp; | &nbsp; &nbsp; {{ po.po_no }}
                                                                </a>
                                                            <a v-if="po.additional_color !== null && inputs.buyer_id === '68'"
                                                               data-toggle="tooltip" data-placement="top" title=""
                                                               data-original-title="Color Name" class="number fwb">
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
                                                                <a data-toggle="tooltip" data-placement="top" title=""
                                                                   data-original-title="Garments Size"
                                                                   class="number fwb">
                                                                    {{ item.size_name }}
                                                                </a>
                                                            </p>
                                                        </td>


                                                        <td class="text-right"> {{ item.qty }}</td>

                                                        <td class="table-warning" :class="item.consumption_status">
                                                            <input type="number" step="any"
                                                                   v-model="item.booking_consumption"
                                                                   class="form-control cursor-pointer"
                                                                   @input="changeMultiConsumption(k,orderDeta.orderPo,po.poSize, orderDeta.total_book_consum, orderDeta)">
                                                        </td>

                                                        <td class="table-warning" :class="item.price_status">
                                                            <input type="number" step="any"
                                                                   v-model="item.booking_unit_price"
                                                                   class="form-control cursor-pointer"
                                                                   @input="changeMultiPrice(k,orderDeta.orderPo,po.poSize, orderDeta.total_book_price, orderDeta)">
                                                        </td>
                                                        <td>{{ item.total_booking_price }}</td>
                                                        <!-- <td>{{ item.variation_unit_price }}</td> -->

                                                        <td class="text-right"> {{ item.booking_max_qty }}</td>
                                                        <td class="table-warning" :class="item.qty_status">
                                                            <input type="number" step="any" v-model="item.booking_qty"
                                                                   class="form-control cursor-pointer price-amount"
                                                                   @input="changeMultiQty(k,orderDeta.orderPo,po.poSize, orderDeta.orderBom.total_booking_price, orderDeta)">
                                                        </td>

                                                        <td class="text-right"> {{ item.booking_value }}</td>
                                                    </tr>
                                                </template>
                                            </template>
                                            <template
                                                v-if="orderDeta.orderBom.depends_on === '2' || orderDeta.orderBom.depends_on === '6'"
                                                v-for="(item,k) in orderDeta.poSize">

                                                <tr>
                                                    <td>
                                                        <p>
                                                            <a data-toggle="tooltip" data-placement="top" title=""
                                                               data-original-title="Garments Color" class="number fwb">
                                                                {{ item.size_name }}
                                                            </a>
                                                        </p>
                                                    </td>

                                                    <td class="text-right"> {{ item.qty }}</td>

                                                    <td class="table-warning" :class="item.consumption_status">
                                                        <input type="number" step="any"
                                                               v-model="item.booking_consumption"
                                                               class="form-control cursor-pointer"
                                                               @input="changeConsumption(k,orderDeta.poSize, orderDeta.total_book_consum, orderDeta)">
                                                    </td>

                                                    <td class="table-warning" :class="item.price_status">
                                                        <input type="number" step="any"
                                                               v-model="item.booking_unit_price"
                                                               class="form-control cursor-pointer"
                                                               @input="changePrice(k,orderDeta.poSize, orderDeta.total_book_price, orderDeta)">
                                                    </td>
                                                    <td>{{ item.total_booking_price }}</td>
                                                    <!-- <td>{{ item.variation_unit_price }}</td> -->

                                                    <td class="text-right"> {{ item.booking_max_qty }}</td>
                                                    <td class="table-warning" :class="item.qty_status">
                                                        <input type="number" step="any" v-model="item.booking_qty"
                                                               class="form-control cursor-pointer price-amount"
                                                               @input="changeQty(k,orderDeta.poSize, orderDeta.orderBom.total_booking_price, orderDeta)">
                                                    </td>

                                                    <td class="text-right"> {{ item.booking_value }}</td>
                                                </tr>
                                            </template>
                                            <template v-if="orderDeta.orderBom.depends_on === '4'"
                                                      v-for="(item,k) in orderDeta.orderPo">
                                                <tr>
                                                    <td>
                                                        <p>
                                                            <a data-toggle="tooltip" data-placement="top" title=""
                                                               data-original-title="Country" class="number fwb">
                                                                {{ item.po_delivery_country_name }}
                                                            </a>
                                                        </p>
                                                        <p>
                                                            <a v-if="item.remarks !== null && inputs.buyer_id === '68'"
                                                               data-toggle="tooltip" data-placement="top" title=""
                                                               data-original-title="PC9" class="number fwb">
                                                                {{ item.remarks }} &nbsp; | &nbsp;
                                                            </a>
                                                            <a data-toggle="tooltip" data-placement="top" title=""
                                                               data-original-title="Color Name" class="number fwb">
                                                                {{ item.additional_color }}
                                                            </a>
                                                        </p>
                                                    </td>
                                                    <td class="text-right">
                                                        <!-- {{ item.qty }} -->
                                                        <input type="number" step="any" v-model="item.qty" class="form-control cursor-pointer" @input="changeGarmentQty(k,orderDeta.orderPo, orderDeta.orderBom.garments_qty, orderDeta)">
                                                    </td>

                                                    <td class="table-warning" :class="item.consumption_status">
                                                        <input type="number" step="any"
                                                               v-model="item.booking_consumption"
                                                               class="form-control cursor-pointer"
                                                               @input="changeConsumption(k,orderDeta.orderPo, orderDeta.total_book_consum, orderDeta)">
                                                    </td>

                                                    <td class="table-warning" :class="item.price_status">
                                                        <input type="number" step="any"
                                                               v-model="item.booking_unit_price"
                                                               class="form-control cursor-pointer"
                                                               @input="changePrice(k,orderDeta.orderPo, orderDeta.total_book_price, orderDeta)">
                                                    </td>
                                                    <td>{{ item.total_booking_price }}</td>
                                                    <!-- <td>{{ item.variation_unit_price }}</td> -->

                                                    <td class="text-right"> {{ item.booking_max_qty }}</td>
                                                    <td class="table-warning" :class="item.qty_status">
                                                        <input type="number" step="any" v-model="item.booking_qty"
                                                               class="form-control cursor-pointer price-amount"
                                                               @input="changeQty(k,orderDeta.orderPo, orderDeta.orderBom.total_booking_price, orderDeta)">
                                                    </td>

                                                    <td class="text-right"> {{ item.booking_value }}</td>
                                                    <td v-if="details.item_name === 'Carton' && details.depends_on === '4'"
                                                        class="text-right">
                                                        <v-select v-model="item.carton_type_id" :options="cartontypes"
                                                                  label="type" :reduce="type=>type.id"
                                                                  placeholder="Choose Carton Type">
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
                                                <td class="fwb tsticky-bottom" :class="orderDeta.orderBom.depends_on < 2?'text-left':'text-right'">
                                                    <p v-if="orderDeta.total_garments > orderDeta.orderBom.garments_qty"
                                                       class="text-red">{{ orderDeta.total_garments }}</p>
                                                    <p v-else>{{ orderDeta.total_garments }}</p>
                                                </td>
                                                <td class="fwb tsticky-bottom">
                                                    <p v-if="orderDeta.total_pi_consum > orderDeta.total_book_consum"
                                                       class="text-red">{{ orderDeta.total_pi_consum }}</p>
                                                    <p v-else>{{ orderDeta.total_pi_consum }}</p>
                                                </td>
                                                <td class="fwb tsticky-bottom">{{ orderDeta.total_pi_unit_price }}</td>
                                                <td class="fwb tsticky-bottom">
                                                    <p v-if="orderDeta.total_pi_price > orderDeta.total_book_price"
                                                       class="text-red">{{ orderDeta.total_pi_price }}</p>
                                                    <p v-else>{{ orderDeta.total_pi_price }}</p>
                                                </td>
                                                <!-- <td class="fwb tsticky-bottom">{{ orderDeta.total_price_varia }}</td> -->
                                                <td class="fwb text-right tsticky-bottom">

                                                    <p>{{ orderDeta.total_book_req_qty }}</p>

                                                </td>
                                                <td class="text-left fwb tsticky-bottom">
                                                    <p v-if="orderDeta.total_pi_req_qty > Math.round(orderDeta.total_book_req_qty)"
                                                       class="text-red">{{ orderDeta.total_pi_req_qty }}</p>
                                                    <p v-else>{{ orderDeta.total_pi_req_qty }}</p>
                                                </td>

                                                <td class="text-right fwb tsticky-bottom">
                                                    <p v-if="parseFloat(orderDeta.total_pi_value) > parseFloat(orderDeta.total_book_value)"
                                                       class="text-red">{{ orderDeta.total_pi_value }}</p>
                                                    <p v-else>{{ orderDeta.total_pi_value }}</p>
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
                        <div class="panel-body pb-0">
                            <div class='row'>
                                <div class='col-xs-12 col-sm-4'>
                                    <div class="form-group has-float-label mb-0">
                                        <textarea v-model="inputs.remarks" id="remarks" class="form-control"
                                                  rows="2"></textarea>
                                        <label for="remarks">Remarks</label>
                                    </div>
                                </div>
                                <div class='col-sm-2 p-0'>
                                    <div class="form-group has-float-label has-required mb-0">
                                        <input type="number" step="any" class="form-control" id="total-garments"
                                               placeholder="Total Garments Qty" v-model="cal_summary.garment_qty"
                                               required readonly>
                                        <label for="total-garments"> Garments</label>
                                    </div>
                                </div>
                                <div class='col-sm-2 pr-0'>
                                    <div class="form-group has-float-label has-required mb-0">
                                        <input type="number" step="any" class="form-control" id="total-qty"
                                               placeholder="Total Qty" v-model="cal_summary.qty" required readonly>
                                        <label for="total-qty"> Total Qty</label>
                                    </div>
                                </div>
                                <div class='col-sm-2 pr-0'>
                                    <div class="form-group has-float-label has-required mb-0">
                                        <input type="number" step="any" class="form-control" id="total-value"
                                               placeholder="Total Value" v-model="cal_summary.value" required
                                               @input="totalValueChange()">
                                        <label for="total-value"> Total Value</label>
                                    </div>
                                </div>
                                <div class='col-sm-2 pr-0' v-if="inputs.block_pi_id">
                                    <div class="form-group has-float-label mb-0">
                                        <input type="number" step="any" class="form-control" :class="inputs.block_remaining_value<0?'bg-danger':''" id="total-value"
                                               placeholder="Total Value" v-model="inputs.block_remaining_value" readonly>
                                        <label for="total-value"> Block Remaining Value</label>
                                    </div>
                                </div>

                            </div>
                            <div class="row">
                                <div class='col-xs-12 col-sm-12 pr0'>
                                    <div v-if="sc_flag === 0 && cost_flag === 0" class="submit-invoice invoice-save-btn pull-right">
                                        <h5 v-if="inputs.tt_foc_type > 0" class="text-danger text-right d-inline">This PI reviews top management, because the PI type is {{ inputs.tt_foc_type == '1'?'TT':'RTGS' }}.  </h5>
                                        <button type="button" class="btn btn-outline-success" @click="formSubmit()"><i class="fa fa-save"></i> Save</button>
                                    </div>
                                    <div v-else-if="sc_flag === 1">
                                        <h5 class="text-danger text-right">These orders ({{ sc_data }}) are not included in any sales contract</h5>
                                        <!-- <h5 class="text-danger"> Sales Contract Not Found ! </h5>
                                        <b class="text-danger">{{ sc_data }}</b> -->
                                    </div>
                                    <div v-if="cost_flag === 1">
                                        <h5 class="text-danger text-right">These orders ({{ cost_data }}) Costing Not completed </h5>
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
    name: "PIDetailsCreate",
    data() {
        return {
            url: window.location.origin,
            booking_supplier_id: '',
            garmentFlag: true,
            comsumptionFlag: true,
            priceFlag: true,
            qtyFlag: true,
            attachments: "",
            req_value: 0,
            sc_flag: 0,
            cost_flag: 0,
            sc_data: '',
            cost_data: '',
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
    props: ['getdata', 'booking_master', 'summary', 'inputs', 'ship_modes', 'pi_categories', 'suppliers', 'cartontypes', 'units','articles'],
    created() {

        setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
        // this.inputs.tt_foc_type = 0;
        // this.inputs.tt_payment_type = 0;
        setTimeout(function () {
            $('html, body').animate({
                scrollTop: $("#booking-details").offset().top
            }, 2000);
        }, 400);
        this.summary.total_price = parseFloat(this.summary.unit_consumption * this.summary.precost_unit_price).toFixed(4);
        // this.fields.shipment_date = this.booking_master.delivery_date;

        if (this.booking_master && this.booking_master.unit_id != undefined) {
            this.booking_master.unit_id = parseInt(this.booking_master.unit_id);
        }
        //
        // setTimeout(() => this.summaryChangeData(), 500);
        // this.onLoadSummary();
        this.summaryCalChange();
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
    updated(){
        // this.onLoadSummary();
    },
    methods: {
        select_block_pi() {
            if (this.inputs.block_pi_id) {
                const select_block_data = this.block_pi.find(({ id }) => id === this.inputs.block_pi_id);
                if(select_block_data){
                    this.inputs.block_remaining_value = parseFloat(select_block_data.block_remaining_value ?? 0) - parseFloat(isNaN(this.cal_summary.value) ? 0 : this.cal_summary.value);
                }else{
                    this.inputs.block_remaining_value = 0;
                }
            }
        },
        summaryChangeData() {
            $(".price-amount").each(function (index, el) {
                $(this).focus();
                // console.log($(this))
                return false;
            });
        },
        onLoadSummary() {
            this.cal_summary.qty = this.booking_master.total_booking_qty;
            this.cal_summary.value = this.booking_master.total_booking_value;
            let garmentQty = 0;
            let totalVa = 0;
            $.each(this.getdata, function (index, details) {
                $.each(details.orderDetails, function (index1, orderDeta) {
                    if (parseInt(orderDeta.orderBom.depends_on) > 0) {
                        totalVa += parseFloat(orderDeta.total_pi_value);
                        garmentQty += parseFloat(orderDeta.total_garments);
                    } else {
                        totalVa += parseFloat(orderDeta.orderBom.booking_value);
                        garmentQty += parseFloat(orderDeta.orderBom.booking_gatments_qty);
                    }
                });
            });
            this.cal_summary.garment_qty = parseInt(garmentQty);
            // this.cal_summary.value = parseFloat(totalVa).toFixed(2);
            this.req_value = parseFloat(totalVa).toFixed(2);
        },
        summaryCalChange() {
            let totalVa = 0;
            let totalQty = 0;
            let garmentQty = 0;
            let scFlag = 0; // sc = sales contract
            let scData = '';
            let cosFlag = 0; // cos = costing status
            let cosData = '';
            $.each(this.getdata, function (index, details) {
                $.each(details.orderDetails, function (index1, orderDeta) {
                    if (parseInt(orderDeta.orderBom.depends_on) > 0) {
                        totalVa += parseFloat(orderDeta.total_pi_value);
                        totalQty += parseFloat(orderDeta.total_pi_req_qty);
                        garmentQty += parseFloat(orderDeta.total_garments);
                    } else {
                        totalVa += parseFloat(orderDeta.orderBom.booking_value);
                        totalQty += parseFloat(orderDeta.orderBom.booking_qty);
                        garmentQty += parseFloat(orderDeta.orderBom.booking_gatments_qty);
                    }
                });
                if(details.order_type != 5){
                    if(details.sales_contract_id === '' || details.sales_contract_id === null){
                        scFlag = 1;
                        scData = scData + details.order_code+', ';
                    }
                    if(details.costing_status != '1'){
                        cosFlag = 1;
                        cosData = scData + details.order_code+', ';
                    }
                }

            });
            this.sc_data = scData;
            this.sc_flag = scFlag;
            this.cost_data = cosData;
            this.cost_flag = cosFlag;
            this.cal_summary.qty = parseFloat(totalQty);
            this.cal_summary.value = parseFloat(totalVa).toFixed(2);
            this.req_value = this.cal_summary.value;
            this.cal_summary.garment_qty = parseInt(garmentQty);
            this.select_block_pi();
        },
        fileChange(e) {
            this.attachments = e.target.files[0];
        },
        changeGarmentQty(key, items, req, itemSum) {
            let garmentQty = 0;
            let item = items[key];
            $.each(items, function (index, val) {
                if (val.qty !== '') {
                    garmentQty += parseFloat(val.qty);
                }
                if(parseInt(val.qty) === 0 || val.qty == ''){
                    val.booking_consumption = 0;
                    val.booking_unit_price = 0;
                }else{
                    if(parseFloat(val.booking_consumption) === 0){
                        val.booking_consumption = itemSum.total_book_consum;
                    }

                    if(parseFloat(val.booking_unit_price) === 0){
                        val.booking_unit_price = itemSum.total_book_unit_price
                    }
                }
            });
            itemSum.total_garments = garmentQty;
            itemSum.orderBom.booking_gatments_qty = garmentQty;
            if (parseFloat(garmentQty) > parseFloat(req)) {
                $.notify("The garment qty can't exceed the costing garment qty!", 'error');
                this.garmentFlag = false;
                item.garment_qty_status = 'table-danger';
            } else {
                this.garmentFlag = true;
                $.each(items, function (index, val) {
                    val.garment_qty_status = 'table-warning';
                });
            }
            this.changeConsumption(key, items, req, itemSum);
        },
        changeConsumption(key, items, req, itemSum) {
            // console.log(key, items, req, itemSum)
            let item = items[key];
            item.booking_qty = Math.round(item.booking_consumption * item.qty);
            let total = 0;
            let bookingConsum = 0;
            let bookingMaxQty = 0;
            let piQty = 0;
            let bookingValue = 0;
            let totalPrice = 0;
            $.each(items, function (index, val) {
                if (val.booking_consumption !== '') {

                    // if (itemSum.orderBom.uom === 'Gross') {
                    //     val.booking_max_qty = parseFloat((val.booking_consumption * val.qty) / 144).toFixed(2);
                    //     val.booking_qty = val.booking_max_qty;
                    // }else if (itemSum.orderBom.uom === 'Dozen') {
                    //     val.booking_max_qty = parseFloat((val.booking_consumption * val.qty) / 12).toFixed(2);
                    //     val.booking_qty = val.booking_max_qty;
                    // }
                    if (typeof itemSum.orderBom.increase_status !== 'undefined' && itemSum.orderBom.increase_status === 1) {
                        $.each(itemSum.orderBom.buyer_items, function (index, el) {
                            let toQty = el.to_qty !== null ? el.to_qty : 100000;
                            if (val.booking_qty >= el.form_qty && val.booking_qty <= toQty) {
                                val.booking_qty = parseFloat(val.booking_qty) + parseFloat(el.extra_qty);
                                // break;
                                return false;
                            }
                        });
                    }

                    val.total_booking_price = parseFloat(val.booking_unit_price * val.booking_consumption).toFixed(4);
                    val.variation_unit_price = parseFloat(itemSum.orderBom.precost_unit_price - val.booking_unit_price).toFixed(4);
                    val.booking_value = parseFloat(val.booking_unit_price * val.booking_qty).toFixed(2);
                    total += parseFloat(parseFloat(val.booking_consumption).toFixed(4));
                    totalPrice += parseFloat(val.total_booking_price);
                    piQty += parseFloat(val.booking_qty);
                    bookingMaxQty += parseFloat(val.booking_max_qty);
                    bookingValue += parseFloat(val.booking_value);
                }
            });
            if (parseFloat(total) > 0) {
                itemSum.total_pi_consum = parseFloat(parseFloat(total) / items.length).toFixed(4);
                itemSum.orderBom.total_pi_consumption = itemSum.total_pi_consum;
                itemSum.orderBom.total_booking_consumption = itemSum.total_book_consum;
            }
            // if(parseFloat(itemSum.total_pi_consum) > parseFloat(req)){
            //     $.notify("The PI consumption can't exceed the booking consumption!", 'error');
            //     this.comsumptionFlag = false;
            //     item.consumption_status = 'table-danger';
            // }else{
            //     this.comsumptionFlag = true;
            //     $.each(items, function(index, val){
            //         val.consumption_status = 'table-warning';
            //     });
            // }
            if (parseFloat(totalPrice) > 0) {
                itemSum.total_pi_price = parseFloat(totalPrice / items.length).toFixed(4);
                itemSum.orderBom.pi_unit_price = itemSum.total_pi_price;
                // itemSum.total_price_varia = parseFloat(itemSum.orderBom.total_price-itemSum.total_book_price).toFixed(4);
            }

            if (itemSum.orderBom.uom === 'Gross' || itemSum.orderBom.uom === 'Dozen') {
                itemSum.total_book_max_req_qty = parseFloat(bookingMaxQty).toFixed(2);
                itemSum.total_pi_req_qty = parseFloat(piQty).toFixed(2);
            } else {
                itemSum.total_book_max_req_qty = Math.round(bookingMaxQty);
                itemSum.total_pi_req_qty = Math.round(piQty);
            }
            itemSum.orderBom.booking_qty = itemSum.total_pi_req_qty;

            if (parseFloat(bookingValue) > 0) {
                itemSum.total_pi_value = parseFloat(bookingValue).toFixed(2);
                itemSum.orderBom.booking_value = itemSum.total_pi_value;
            }
            this.summaryCalChange();

        },
        changePrice(key, items, req, itemSum) {
            // console.log(key, items, req, itemSum)
            let item = items[key];
            let total = 0;
            let bookingValue = 0;
            let totalPrice = 0;
            $.each(items, function (index, val) {
                if (val.booking_unit_price !== '') {
                    val.total_booking_price = parseFloat(val.booking_unit_price * val.booking_consumption).toFixed(4);
                    val.variation_unit_price = parseFloat(itemSum.orderBom.precost_unit_price - val.booking_unit_price).toFixed(4);
                    val.booking_value = parseFloat(val.booking_unit_price * val.booking_qty).toFixed(2);
                    total += parseFloat(parseFloat(val.booking_unit_price).toFixed(4));
                    totalPrice += parseFloat(val.total_booking_price);
                    bookingValue += parseFloat(val.booking_value);
                }
            });

            if (parseFloat(totalPrice) > 0) {
                itemSum.total_pi_price = parseFloat(parseFloat(totalPrice) / items.length).toFixed(4);
                // itemSum.total_price_varia = parseFloat(itemSum.orderBom.total_price-itemSum.total_book_price).toFixed(4);

            }
            // if(parseFloat(itemSum.total_pi_price) > parseFloat(req)){
            //     $.notify("The PI price can't exceed the booking price!", 'error');
            //     this.priceFlag = false;
            //     item.price_status = 'table-danger';
            // }else{
            //     this.priceFlag = true;
            //     $.each(items, function(index, val){
            //         val.price_status = 'table-warning';
            //     });
            // }

            if (parseFloat(total) > 0) {
                itemSum.booking_unit_price = parseFloat(total / items.length).toFixed(4);
                itemSum.total_pi_unit_price = itemSum.booking_unit_price;
                itemSum.orderBom.pi_unit_price = itemSum.booking_unit_price;
            }

            if (parseFloat(bookingValue) > 0) {
                itemSum.total_pi_value = parseFloat(bookingValue).toFixed(2);
                itemSum.orderBom.booking_value = itemSum.total_pi_value;
            }
            this.summaryCalChange();
        },
        changeQty(key, items, req, itemSum) {
            let item = items[key];
            // if(parseFloat(item.booking_qty) > parseFloat(item.booking_max_qty)){
            //     $.notify("The PI qty can't exceed the booking required qty!", 'error');
            //     item.booking_qty = item.booking_max_qty;
            // }
            item.booking_value = parseFloat(item.booking_unit_price * item.booking_qty).toFixed(2);
            let bookingQty = 0;
            let bookingVal = 0;
            $.each(items, function (index, val) {
                if (parseFloat(val.booking_qty) > 0) {
                    bookingQty += parseFloat(val.booking_qty);
                    bookingVal += parseFloat(val.booking_value);
                }
            });
            if (itemSum.orderBom.uom === 'Gross' || itemSum.orderBom.uom === 'Dozen') {
                itemSum.total_pi_req_qty = parseFloat(bookingQty).toFixed(2);
            } else {
                itemSum.total_pi_req_qty = Math.round(bookingQty);
            }
            itemSum.orderBom.booking_qty = itemSum.total_pi_req_qty;
            // itemSum.total_pi_value = parseFloat(parseFloat(bookingQty * itemSum.total_pi_unit_price)).toFixed(2);
            itemSum.total_pi_value = parseFloat(bookingVal).toFixed(2);
            itemSum.orderBom.booking_value = itemSum.total_pi_value;
            this.summaryCalChange();
        },
        changeMultiConsumption(key, multiItems, items, req, itemSum) {
            // console.log(key, items, req, itemSum)
            let item = items[key];
            item.booking_qty = Math.round(item.booking_consumption * item.qty);
            /*if (itemSum.orderBom.uom === 'Gross') {
                item.booking_max_qty = parseFloat((item.booking_consumption * item.qty) / 144).toFixed(2);
                item.booking_qty = item.booking_max_qty;
            }else if (itemSum.orderBom.uom === 'Dozen') {
                item.booking_max_qty = parseFloat((item.booking_consumption * item.qty) / 12).toFixed(2);
                item.booking_qty = item.booking_max_qty;
            }*/
            item.total_booking_price = parseFloat(item.booking_unit_price * item.booking_consumption).toFixed(4);
            item.variation_unit_price = parseFloat(itemSum.orderBom.precost_unit_price - item.booking_unit_price).toFixed(4);
            item.booking_value = parseFloat(item.booking_unit_price * item.booking_qty).toFixed(2);

            let total = 0;
            let bookingConsum = 0;
            let bookingMaxQty = 0;
            let piQty = 0;
            let bookingValue = 0;
            let totalPrice = 0;
            let itemCount = 0;
            $.each(multiItems, function (i, mitem) {
                $.each(mitem.poSize, function (index, val) {
                    if (val.booking_consumption !== '') {
                        itemCount += 1;

                        total += parseFloat(parseFloat(val.booking_consumption).toFixed(4));
                        totalPrice += parseFloat(val.total_booking_price);
                        piQty += parseFloat(val.booking_qty);
                        bookingMaxQty += parseFloat(val.booking_max_qty);
                        bookingValue += parseFloat(val.booking_value);
                    }
                });
            });
            if (parseFloat(total) > 0) {
                itemSum.total_pi_consum = parseFloat(parseFloat(total) / itemCount).toFixed(4);
                itemSum.orderBom.total_pi_consumption = itemSum.total_pi_consum;
                itemSum.orderBom.total_booking_consumption = itemSum.total_book_consum;
            }
            // if(parseFloat(itemSum.total_pi_consum) > parseFloat(req)){
            //     $.notify("The PI consumption can't exceed the booking consumption!", 'error');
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
            if (parseFloat(totalPrice) > 0) {
                itemSum.total_pi_price = parseFloat(totalPrice / itemCount).toFixed(4);
                itemSum.orderBom.pi_unit_price = itemSum.total_pi_price;
                // itemSum.total_price_varia = parseFloat(itemSum.orderBom.total_price-itemSum.total_book_price).toFixed(4);
            }
            if (parseFloat(bookingMaxQty) > 0) {
                if (itemSum.orderBom.uom === 'Gross' || itemSum.orderBom.uom === 'Dozen') {
                    itemSum.total_book_max_req_qty = parseFloat(bookingMaxQty).toFixed(2);
                    itemSum.total_pi_req_qty = parseFloat(piQty).toFixed(2);
                } else {
                    itemSum.total_book_max_req_qty = Math.round(bookingMaxQty);
                    itemSum.total_pi_req_qty = Math.round(piQty);
                }
                itemSum.orderBom.booking_qty = itemSum.total_pi_req_qty;
            }

            if (parseFloat(bookingValue) > 0) {
                itemSum.total_pi_value = parseFloat(parseFloat(bookingValue)).toFixed(2);
                itemSum.orderBom.booking_value = itemSum.total_pi_value;
            }
            this.summaryCalChange();

        },
        changeMultiPrice(key, multiItems, items, req, itemSum) {
            // console.log(key, items, req, itemSum)
            let item = items[key];
            let total = 0;
            let bookingValue = 0;
            let totalPrice = 0;
            let itemCount = 0;
            $.each(multiItems, function (i, mitem) {
                $.each(mitem.poSize, function (index, val) {
                    if (val.booking_unit_price !== '') {
                        itemCount += 1;
                        val.total_booking_price = parseFloat(val.booking_unit_price * val.booking_consumption).toFixed(4);
                        val.variation_unit_price = parseFloat(itemSum.orderBom.precost_unit_price - val.booking_unit_price).toFixed(4);
                        val.booking_value = parseFloat(val.booking_unit_price * val.booking_qty).toFixed(2);
                        total += parseFloat(parseFloat(val.booking_unit_price).toFixed(4));
                        totalPrice += parseFloat(val.total_booking_price);
                        bookingValue += parseFloat(val.booking_value);
                    }
                });
            });
            if (parseFloat(totalPrice) > 0) {
                itemSum.total_pi_price = parseFloat(parseFloat(totalPrice) / itemCount).toFixed(4);
                // itemSum.total_price_varia = parseFloat(itemSum.orderBom.total_price-itemSum.total_book_price).toFixed(4);

            }
            // if(parseFloat(itemSum.total_pi_price) > parseFloat(req)){
            //     $.notify("The PI price can't exceed the booking price!", 'error');
            //     this.priceFlag = false;
            //     item.price_status = 'table-danger';
            // }else{
            //     this.priceFlag = true;
            //     $.each(items, function(index, val){
            //         val.price_status = 'table-warning';
            //     });
            // }

            if (parseFloat(total) > 0) {
                itemSum.booking_unit_price = parseFloat(total / itemCount).toFixed(4);
                itemSum.total_pi_unit_price = itemSum.booking_unit_price;
                itemSum.orderBom.pi_unit_price = itemSum.booking_unit_price;
            }

            if (parseFloat(bookingValue) > 0) {
                itemSum.total_pi_value = parseFloat(bookingValue).toFixed(2);
                itemSum.orderBom.booking_value = itemSum.total_pi_value;
            }
            this.summaryCalChange();
        },
        changeMultiQty(key, multiItems, items, req, itemSum) {
            let item = items[key];
            // if(parseFloat(item.booking_qty) > parseFloat(item.booking_max_qty)){
            //     $.notify("The PI qty can't exceed the booking required qty!", 'error');
            //     item.booking_qty = item.booking_max_qty;
            // }
            item.booking_value = parseFloat(item.booking_unit_price * item.booking_qty).toFixed(2);
            let bookingQty = 0;
            let bookingMaxQty = 0;
            let bookingValue = 0;
            $.each(multiItems, function (i, mitem) {
                $.each(mitem.poSize, function (index, val) {
                    /*if (itemSum.orderBom.uom === 'Gross') {
                        val.booking_max_qty = parseFloat((val.booking_consumption * val.qty) / 144).toFixed(2);
                    }else if (itemSum.orderBom.uom === 'Dozen') {
                        val.booking_max_qty = parseFloat((val.booking_consumption * val.qty) / 12).toFixed(2);
                    } else {
                        val.booking_max_qty = Math.round(val.booking_consumption * val.qty);
                    }*/
                    val.booking_max_qty = Math.round(val.booking_consumption * val.qty);
                    bookingMaxQty += parseFloat(val.booking_max_qty);
                    if (val.booking_qty !== '') {
                        bookingQty += parseFloat(val.booking_qty);
                        bookingValue += parseFloat(val.booking_value);
                    }
                });
            });
            if (itemSum.orderBom.uom === 'Gross' || itemSum.orderBom.uom === 'Dozen') {
                itemSum.total_pi_req_qty = parseFloat(bookingQty).toFixed(2);
            } else {
                itemSum.total_pi_req_qty = Math.round(bookingQty);
            }
            itemSum.orderBom.booking_qty = itemSum.total_pi_req_qty;
            itemSum.total_pi_value = parseFloat(bookingValue).toFixed(2);
            itemSum.orderBom.booking_value = itemSum.total_pi_value;
            this.summaryCalChange();
        },
        changeSummary(item) {
            item.booking_value = parseFloat(item.pi_unit_price * item.booking_qty).toFixed(2);
            this.summaryCalChange();
        },
        changeSinGarmentQty(item){
            if(parseInt(item.booking_gatments_qty) === 0 || item.booking_gatments_qty == ''){
                item.total_pi_consumption = 0;
                item.pi_unit_price = 0;
            }else{
                if(parseFloat(item.booking_gatments_qty) > parseFloat(item.garments_qty)){
                    $.notify("The garment qty can't exceed the costing garment qty!", 'error');
                    item.booking_gatments_qty = item.garments_qty;
                }
                if(parseFloat(item.total_pi_consumption) === 0){
                    item.total_pi_consumption = item.booking_consumption;
                }

                if(parseFloat(item.pi_unit_price) === 0){
                    item.pi_unit_price = item.booking_unit_price
                }
            }
            this.changeSinConsumption(item);
        },
        changeSinConsumption(item) {
            // console.log(item)
            // if(parseFloat(item.total_pi_consumption) > parseFloat(item.total_booking_consumption)){
            //     $.notify("The PI consumption can't exceed the booking consumption!", 'error');
            //     item.total_pi_consumption = item.total_booking_consumption;
            // }
            item.booking_qty = parseFloat(item.total_pi_consumption * item.booking_gatments_qty).toFixed(4);
            /*if (item.uom === 'Gross') {
                item.booking_qty = parseFloat((item.total_pi_consumption * item.garments_qty) / 144).toFixed(2);
            }else if (item.uom === 'Dozen') {
                item.booking_qty = parseFloat((item.total_pi_consumption * item.garments_qty) / 12).toFixed(2);
            }*/

            this.changeSummary(item);
        },
        changeSinPrice(item) {
            // if(parseFloat(item.pi_unit_price) > parseFloat(item.booking_unit_price)){
            //     $.notify("The PI price can't exceed the booking price!", 'error');
            //     item.pi_unit_price = item.booking_unit_price;
            // }

            item.total_pi_price = parseFloat(item.total_pi_consumption * item.pi_unit_price).toFixed(4);

            // item.total_price_variation = parseFloat(item.total_price - item.total_booking_price).toFixed(4);
            this.changeSummary(item);
        },
        changeSinQty(item) {
            // if(parseFloat(item.booking_qty) > parseFloat(item.total_booking_require_qty)){
            //     $.notify("The PI qty can't exceed the booking required qty!", 'error');
            //     item.booking_qty = item.total_booking_require_qty;
            // }
            this.changeSummary(item);
        },
        totalValueChange() {
            let dif = Math.abs(this.req_value - this.cal_summary.value);
            if (dif > 1) {
                this.cal_summary.value = this.req_value;
                $.notify("The pi value can't difference <> 1", 'error');
            }
            this.select_block_pi();
        },
        formSubmit() {
            let flag = 0;
            this.inputs.contract_id = this.contract_id;
            if (!this.comsumptionFlag) {
                $.notify("The PI consumption can't exceed the booking consumption!", 'error');
                flag = 1;
            }
            if (!this.garmentFlag) {
                $.notify("The garment qty can't exceed the costing garment qty!", 'error');
                flag = 1;
            }
            if (!this.priceFlag) {
                $.notify("The PI price can't exceed the booking price!", 'error');
                flag = 1;
            }
            if (!this.qtyFlag) {
                $.notify("The PI qty can't exceed the booking required qty!", 'error');
                flag = 1;
            }
            if (this.inputs.block_pi_id && this.inputs.block_remaining_value<0) {
                $.notify("The Block Remaining Value can't less than Zero!", 'error');
                flag = 1;
            }
            if (this.inputs.contract_id ==null) {
                $.notify("The Sales Contract is Required!", 'error');
                flag = 1;
            }

            let over_booking_consumption = 0;
            let over_booking_value = 0;
            let article_missing = 0;
            Object.values(this.getdata).forEach(details => {
                details.orderDetails.forEach(orderDeta => {
                    if(parseInt(orderDeta.orderBom.mr_material_category_mcat_id) === 1 && (orderDeta.orderBom.depends_on !== '' && parseInt(orderDeta.orderBom.depends_on) === 1))
                    {
                        if(parseFloat(orderDeta.total_pi_value) > parseFloat(orderDeta.total_book_value))
                        {
                            over_booking_value++;
                            $.notify(`The order ${orderDeta.orderBom.order_code} pi value ${parseFloat(orderDeta.total_pi_value)} can't be greater then required value ${parseFloat(orderDeta.total_book_value)}!`, 'error');
                        }
                        orderDeta.orderPo.forEach(item => {
                            if(!item.art_id)
                            {
                                article_missing++;
                                $.notify(`The order ${orderDeta.orderBom.order_code} color ${item.color_name} article is required`,'error');
                            }
                        });
                        if(parseFloat(orderDeta.total_pi_consum) > parseFloat(orderDeta.total_book_consum))
                        {
                            over_booking_consumption++;
                            $.notify(`The order ${orderDeta.orderBom.order_code} pi consumption ${parseFloat(orderDeta.total_pi_consum)} can't be greater then booking consumption ${parseFloat(orderDeta.total_book_consum)}!`, 'error');
                        }

                    }else if (parseInt(orderDeta.orderBom.mr_material_category_mcat_id) === 1 && (orderDeta.orderBom.depends_on === '' || parseInt(orderDeta.orderBom.depends_on) === 0)){
                        if(parseFloat(orderDeta.orderBom.booking_value) > parseFloat(orderDeta.total_req_value))
                        {
                            over_booking_value++;
                            $.notify(`The order ${orderDeta.orderBom.order_code} pi value ${parseFloat(orderDeta.orderBom.booking_value)} can't be greater then required value ${parseFloat(orderDeta.total_req_value)}!`, 'error');
                        }
                        if(!orderDeta.orderBom.art_id)
                        {
                            article_missing++;
                            $.notify(`The order ${orderDeta.orderBom.order_code} article is required`,'error');
                        }

                        if(parseFloat(orderDeta.orderBom.total_pi_consumption) > parseFloat(orderDeta.orderBom.total_booking_consumption))
                        {
                            over_booking_consumption++;
                            $.notify(`The order ${orderDeta.orderBom.order_code} pi consumption ${parseFloat(orderDeta.orderBom.total_pi_consumption)} can't be greater then booking consumption ${parseFloat(orderDeta.orderBom.total_booking_consumption)}!`, 'error');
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
                if(this.inputs.remarks != ''){
                    flag = 0;
                }
            }

            if (flag === 0) {
                let formData = new FormData();
                let files = this.attachments;
                formData.append("files", files);
                const config = {headers: {"Content-Type": "multipart/form-data"}};
                this.inputs.pi_details = this.singleBom;
                this.inputs.data = this.getdata;
                this.inputs.booking_master = this.booking_master;
                this.inputs.cal_summary = this.cal_summary;
                formData.append("inputs", JSON.stringify(this.inputs));
                $('.app-loader').show();

                axios.post(this.url + '/merch/pi-common-booking', formData, config)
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
            }

        },
    },
    mounted() {
        let self = this;
        // // console.log(this.fields.supplier_id)
        setTimeout(function(){
            // self.booking_supplier_id = self.fields.supplier_id;
            // self.inputs.tt_foc_type = 0;
            // self.inputs.tt_payment_type = 0;
        }, 400);
    }
}
</script>
<style scoped>
.panel-danger{
    border-color: red !important;
}
.fixed_making {
    height: calc(45vh);
    overflow: auto;
}

.form-control {
    line-height: 20px;
}

.fixed_making {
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

.type-active {
    box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
    color: #000;
}

.top_fixed_area td {
    background: #e5e5e5;
    position: sticky;
    top: 47px;
    box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
    color: #000;
    z-index: 1;
}

.table-fiexed-section thead tr th {
    background: #ceebee;
    position: -webkit-sticky;
    position: sticky;
    top: -16px;
    box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
    color: #000;
    z-index: 5;
}
</style>

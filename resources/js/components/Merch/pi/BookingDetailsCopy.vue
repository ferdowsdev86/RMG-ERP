<template>
    <div class="load-costing">
        <div class="page-content content-show table-section-content" id="booking-details">
            <div class="panel panel-warning border-panel">
                <div class="panel-heading">PI Summary<b></b></div>
                <div class="panel-body pb-0">
                    <div class="row">
                        <div class="col-xs-12 col-sm-2 pr-0">
                            <div class="form-group has-float-label has-required">
                                <input type="text" class="form-control" id="pi-no" @keydown.space.prevent
                                    placeholder="Enter PI Number..." v-model="pi.pi_no" required
                                    autocomplete="off" readonly />
                                <label for="pi-no">PI No.</label>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-2 pr-0">
                            <div class="form-group has-float-label has-required">
                                <input type="date" class="form-control" id="piDate" placeholder="PI Date"
                                    v-model="pi.pi_date" required />
                                <label for="piDate">PI Date</label>
                            </div>
                        </div>
                        <div class="col-sm-2 pr-0">
                            <div class="form-group has-float-label has-required">
                                <v-select v-model="pi.pi_category" :options="attributes.pi_categories"
                                    placeholder="Choose PI Category..." id="pi-category"> </v-select>
                                <label for="pi-category">PI Category </label>
                            </div>
                        </div>
                        <div class="col-sm-2 pr-0">
                            <div class="form-group has-float-label has-required">
                                <v-select v-model="pi.ship_mode" :options="attributes.ship_modes"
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

                        <div class="col-xs-12 col-sm-4">
                            <div class="form-group has-float-label has-required mb-0">
                                <input type="text" class="form-control" id="supplier" placeholder="Supplier Name" v-model="pi.supplier_name" readonly/>
                                <!-- <v-select v-model="pi.mr_supplier_sup_id" :options="attributes.suppliers" label="sup_name" :reduce="sup_name=>sup_name.sup_id" placeholder="Choose Supplier..." id="supplier">
                                    <template slot="option.sup_id" slot-scope="option">
                                      <div style="display: flex; align-items: baseline">
                                        <p>{{ option.sup_name }}</p>
                                      </div>
                                    </template>
                                </v-select> -->
                                <label for="supplier">PI Supplier</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-2 pr-0">
                            <div class="form-group has-float-label has-required">
                                <v-select v-model="pi.unit_id" :options="attributes.units"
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
                                <input type="date" class="form-control" id="last_shipment_date" placeholder="Last Shipment Date" v-model="pi.last_shipment_date"/>
                                <label for="last_shipment_date">Last Shipment Date</label>
                            </div>
                        </div>
                        <!-- <div class="col-xs-12 col-sm-2">
                            <div  class="form-group has-float-label">
                                <v-select class="select-data" v-model="pi.block_pi_id" :options="block_pi"
                                    label="pi_no" :reduce="(pi) => pi.id" @input="select_block_pi"
                                    placeholder="Choose Block PI..."></v-select>

                                <label for="block_pi"> Block PI </label>
                            </div>
                        </div> -->
                        <div class="col-xs-12 col-sm-2">
                            <div  class="form-group has-float-label has-required">
                                <v-select id="sales_contract" class="select-data" v-model="pi.contract_id" :options="attributes.sales_contract"
                                    label="lc_contract_no" :reduce="(contract) => contract.id" placeholder="Choose Sales Contract..."></v-select>

                                <label for="sales_contract"> Sales Contract </label>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-3">
                            <div class="form-group has-float-label mb-0">
                                <input type="file" class="form-control" id="pi-file" placeholder="PI file" @change="fileChange"/>
                                <label for="pi-file">PI Upload</label>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-2">
                            <div  class="form-group has-float-label has-required">
                                <v-select id="cancel_status" class="select-data" v-model="cancel" :options="cancel_status"
                                    label="key" :reduce="(c) => c.value" placeholder="Select Please..."></v-select>
                                <label for="cancel_status">Cancel Status</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="item_section">
                <div v-for="(details, f) in pi_details" :key="f">
                    <div class="panel border-1">
                        <div class="panel-body pb-0" :class="(details.depends_on === '2' || details.depends_on === '6' || details.depends_on === '3' || details.depends_on === '5')?'fixed_making':''">
                            <div class='row'>
                                <div class='col-sm-2 pr-0'>
                                    <div class="form-group has-float-label">
                                        <input type="text" class="form-control" id="order-no" :value="details.order_code" placeholder="Order No" autocomplete="off" readonly>
                                        <label for="order-no">Order No</label>
                                    </div>
                                </div>
                                <div class='col-sm-2 pr-0'>
                                    <div class="form-group has-float-label">
                                        <input type="text" class="form-control" id="item-name" :value="details.item_name" placeholder="Item Name" readonly>
                                        <label for="item-name">Item Name</label>
                                    </div>
                                </div>

                                <div class='col-sm-2 pr-0' v-if="details.depends_on !== '0' && details.depends_on !== '1'">
                                    <div class="form-group has-float-label">
                                        <input type="text" class="form-control" id="article" :value="details.article_name" placeholder="Article" readonly>
                                        <label for="article">Article </label>
                                    </div>
                                </div>
                                <div class='col-sm-1 pr-0'>
                                    <div class="form-group has-float-label">
                                        <input type="text" class="form-control" id="uom" :value="details.uom_name" placeholder="UOM" autocomplete="off" readonly>
                                        <label for="uom">UOM</label>
                                    </div>
                                </div>

                                <div class='col-sm-1 pr-0'>
                                    <div class="form-group has-float-label" v-if="details.mr_cat_item_mcat_id === '1'">
                                        <input type="text" class="form-control" id="width" :value="details.size" placeholder="Width" autocomplete="off" readonly>
                                        <label for="width">Width</label>
                                    </div>
                                </div>
                                <div class="col-sm-1 pr-0">
                                    <div class="form-group has-float-label mb-0">
                                        <input type="text" class="form-control" id="hs_code"
                                            v-model="details.hs_code" />
                                        <label for="hs_code">HS Code</label>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class='pr0'>
                                        <div class="form-group has-float-label">
                                            <textarea v-model="details.description" id="description" class="form-control" rows="2"></textarea>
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
                                            <th class="vertical-align" width="120">Unit Price</th>
                                            <th class="vertical-align" width="120">Total Price</th>
                                            <!-- <th class="vertical-align" width="80">Price Variation</th> -->
                                            <th class="vertical-align" width="100">Booking Qty</th>
                                            <th class="vertical-align" width="140">PI Qty</th>
                                            <th class="vertical-align" width="120">Required Value</th>
                                            <th v-if="details.item_name === 'Carton' && details.depends_on === '4'" class="vertical-align" width="120">Carton Type</th>
                                        </tr>
                                    </thead>
                                    <tbody class="xyz-body ">
                                        <tr>
                                            <template v-if="details.depends_on !== '0' && details.depends_on !== '' && details.item_name === 'Carton' && details.depends_on === '4'">
                                                <td :colspan="12" class="text-right">
                                                    <span><b>Required Value: </b>{{ parseFloat(details.precost_value).toFixed(2) }}</span>
                                                    <span class="mx-3"><b>Prev. Booking Value: </b>{{ parseFloat(details.previous_value).toFixed(2) }}</span>
                                                    <span><b>Remaining Booking Value: </b>{{ parseFloat(details.remaining_value).toFixed(2) }}</span>
                                                </td>
                                            </template>
                                            <template v-else-if="details.depends_on === '0' && details.depends_on === '' && details.item_name === 'Carton' && details.depends_on === '4'">
                                                <td :colspan="13" class="text-right">
                                                    <span><b>Required Value: </b>{{ parseFloat(details.precost_value).toFixed(2) }}</span>
                                                    <span class="mx-3"><b>Prev. Booking Value: </b>{{ parseFloat(details.previous_value).toFixed(2) }}</span>
                                                    <span><b>Remaining Booking Value: </b>{{ parseFloat(details.remaining_value).toFixed(2) }}</span>
                                                </td>
                                            </template>
                                            <template v-else-if="details.depends_on !== '0' && details.depends_on !== '' && details.item_name !== 'Carton' && details.depends_on !== '4'">
                                                <td :colspan="11" class="text-right">
                                                    <span><b>Required Value: </b>{{ parseFloat(details.precost_value).toFixed(2) }}</span>
                                                    <span class="mx-3"><b>Prev. Booking Value: </b>{{ parseFloat(details.previous_value).toFixed(2) }}</span>
                                                    <span><b>Remaining Booking Value: </b>{{ parseFloat(details.remaining_value).toFixed(2) }}</span>
                                                </td>
                                            </template>
                                            <template v-else-if="details.depends_on === '0' && details.item_name !== 'Carton' && details.depends_on !== '4'">
                                                <td :colspan="12" class="text-right">
                                                    <span><b>Required Value: </b>{{ parseFloat(details.precost_value).toFixed(2) }}</span>
                                                    <span class="mx-3"><b>Prev. Booking Value: </b>{{ parseFloat(details.previous_value).toFixed(2) }}</span>
                                                    <span><b>Remaining Booking Value: </b>{{ parseFloat(details.remaining_value).toFixed(2) }}</span>
                                                </td>
                                            </template>
                                        </tr>
                                        <template v-if="details.depends_on === '0'">
                                            <tr>
                                                <td class="text-right"> {{ details.color_name }}</td>
                                                <td class="text-right"> {{ details.size }}</td>
                                                <td class="text-right">
                                                    <v-select v-model="details.art_id" :options="Object.values(articles)" label="art_name"
                                                                :reduce="(art) => art.id"
                                                                placeholder="Choose Article..."
                                                                style="width:180px;background:white;">
                                                    </v-select>
                                                </td>
                                                <td class="text-right">
                                                    <!-- {{ details.garments_qty }} -->
                                                    <input type="number" step="any" v-model="details.garments_qty" class="form-control cursor-pointer" @input="changeSinGarmentQty(details)">
                                                </td>

                                                <td class="table-warning" :class="details.consumption_status">
                                                    <input type="number" step="any" :class="parseFloat(details.consumption) > parseFloat(details.cost_consumption) ? 'text-danger' : ''" v-model="details.consumption" class="form-control cursor-pointer" @input="changeSinConsumption(details)">
                                                </td>

                                                <td class="table-warning" :class="details.price_status">
                                                    <input type="number" step="any" v-model="details.pi_unit_price" class="form-control cursor-pointer" @input="changeSinPrice(details)">
                                                </td>
                                                <td>{{ details.total_pi_price }}</td>
                                                <!-- <td>{{ details.total_price_variation }}</td> -->

                                                <td class="text-right"> {{ details.booking_qty }}</td>
                                                <td class="table-warning" :class="details.qty_status">
                                                    <input type="number" step="any" v-model="details.pi_qty" class="form-control cursor-pointer" @input="changeSinQty(details)">
                                                </td>

                                                <td class="text-right" :class="parseFloat(details.pi_value) > parseFloat(details.remaining_value) ? 'text-danger' : ''"> {{ details.pi_value }}</td>
                                            </tr>
                                        </template>
                                        <template v-if="details.depends_on === '1'" v-for="(item,k) in details.po_size_details">
                                            <tr>
                                                <td>
                                                    <p>
                                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Garments Color"  class="number fwb">
                                                        {{ item.clr_name }}
                                                        </a>
                                                    </p>
                                                    <p>
                                                        <a v-if="item.remarks !== null && pi.mr_buyer_b_id === '68'" data-toggle="tooltip" data-placement="top" title="" data-original-title="PC9"  class="number fwb">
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
                                                <td class="text-right">
                                                     <!-- {{ item.garment_qty }} -->
                                                    <input type="number" step="any" v-model="item.garment_qty" class="form-control cursor-pointer" @input="changeGarmentQty(k,details.po_size_details, details)">
                                                </td>

                                                <td class="table-warning" :class="item.consumption_status">
                                                    <input type="number" step="any" v-model="item.pi_unit_consumption" class="form-control cursor-pointer" @input="changeConsumption(k,details.po_size_details, details)">
                                                </td>

                                                <td class="table-warning" :class="item.price_status">
                                                    <input type="number" step="any" v-model="item.pi_price" class="form-control cursor-pointer" @input="changePrice(k,details.po_size_details, details)">
                                                </td>
                                                <td>{{ item.total_pi_price }}</td>

                                                <td class="text-right"> {{ item.bk_qty }}</td>
                                                <td class="table-warning" :class="item.qty_status">
                                                    <input type="number" step="any" v-model="item.pi_qty" class="form-control cursor-pointer" @input="changeQty(k,details.po_size_details, details)">
                                                </td>

                                                <td class="text-right"> {{ item.pi_value }}</td>
                                            </tr>
                                        </template>
                                        <template v-if="details.depends_on === '2' || details.depends_on === '6' || details.depends_on === '5'" v-for="(item,k) in details.po_size_details">
                                            <tr>
                                                <td>
                                                    <p>
                                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Garments Color"  class="number fwb">
                                                            {{ item.size }}
                                                        </a>
                                                    </p>
                                                </td>

                                                <td class="text-right"> {{ item.garment_qty }}</td>

                                                <td class="table-warning" :class="item.consumption_status">
                                                    <input type="number" step="any" v-model="item.pi_unit_consumption" class="form-control cursor-pointer" @input="changeConsumption(k,details.po_size_details, details)">
                                                </td>

                                                <td class="table-warning" :class="item.price_status">
                                                    <input type="number" step="any" v-model="item.pi_price" class="form-control cursor-pointer" @input="changePrice(k,details.po_size_details, details)">
                                                </td>
                                                <td>{{ item.total_pi_price }}</td>

                                                <td class="text-right"> {{ item.bk_qty }}</td>
                                                <td class="table-warning" :class="item.qty_status">
                                                    <input type="number" step="any" v-model="item.pi_qty" class="form-control cursor-pointer" @input="changeQty(k,details.po_size_details, details)">
                                                </td>

                                                <td class="text-right"> {{ item.pi_value }}</td>
                                            </tr>
                                        </template>
                                        <template v-if="details.depends_on === '3'" v-for="(po,k) in details.po_size_details">
                                            <tr class="type-active top_fixed_area">
                                                <td colspan="8">
                                                    <h4 class="capilize" >
                                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Garments Color"  class="number fwb">
                                                            {{ k }}
                                                        </a>
                                                    </h4>
                                                </td>
                                            </tr>
                                            <template v-for="(item, k) in po">
                                                <tr>
                                                    <td>
                                                        <p>
                                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Garments Size"  class="number fwb">
                                                                {{ item.size?item.size:null }}
                                                            </a>
                                                        </p>
                                                    </td>


                                                    <td class="text-right"> {{ item.garment_qty }}</td>

                                                    <td class="table-warning" :class="item.consumption_status">
                                                        <input type="number" step="any" v-model="item.pi_unit_consumption" class="form-control cursor-pointer" @input="changeMultiConsumption(k,details.po_size_details, details)">
                                                    </td>

                                                    <td class="table-warning" :class="item.price_status">
                                                        <input type="number" step="any" v-model="item.pi_price" class="form-control cursor-pointer" @input="changeMultiPrice(k,details.po_size_details, details)">
                                                    </td>
                                                    <td>{{ item.total_pi_price }}</td>

                                                    <td class="text-right"> {{ item.bk_qty }}</td>
                                                    <td class="table-warning" :class="item.qty_status">
                                                        <input type="number" step="any" v-model="item.pi_qty" class="form-control cursor-pointer" @input="changeMultiQty(k,details.po_size_details, po, details)">
                                                    </td>

                                                    <td class="text-right"> {{ item.pi_value }}</td>
                                                </tr>
                                            </template>
                                        </template>
                                        <template v-if="details.depends_on === '4'" v-for="(item,k) in details.po_size_details">
                                            <tr>
                                                <td>
                                                    <p>
                                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Country"  class="number fwb">
                                                        {{ item.country_name }}
                                                        </a>
                                                    </p>
                                                    <p>
                                                        <a v-if="item.remarks !== null && pi.mr_buyer_b_id === '68'" data-toggle="tooltip" data-placement="top" title="" data-original-title="PC9"  class="number fwb">
                                                        {{ item.remarks }}  &nbsp; | &nbsp;
                                                        </a>
                                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Color Name"  class="number fwb">
                                                        {{ item.additional_color }}
                                                        </a>
                                                    </p>
                                                </td>
                                                <td class="text-right">
                                                    <input type="number" step="any" v-model="item.garment_qty" class="form-control cursor-pointer" @input="changeGarmentQty(k,details.po_size_details, details)">
                                                </td>

                                                <td class="table-warning" :class="item.consumption_status">
                                                    <input type="number" step="any" v-model="item.pi_unit_consumption" class="form-control cursor-pointer" @input="changeConsumption(k,details.po_size_details, details)">
                                                </td>

                                                <td class="table-warning" :class="item.price_status">
                                                    <input type="number" step="any" v-model="item.pi_price" class="form-control cursor-pointer" @input="changePrice(k,details.po_size_details, details)">
                                                </td>
                                                <td>{{ item.total_pi_price }}</td>

                                                <td class="text-right"> {{ item.bk_qty }}</td>
                                                <td class="table-warning" :class="item.qty_status">
                                                    <input type="number" step="any" v-model="item.pi_qty" class="form-control cursor-pointer" @input="changeQty(k,details.po_size_details, details)">
                                                </td>

                                                <td class="text-right"> {{ item.pi_value }}</td>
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
                                        <tr v-if="details.depends_on !== '' && details.depends_on > 0">
                                            <td class="tsticky-bottom"  :colspan="details.depends_on == '1' ? 2  : 1"><h4 class="capilize fwb">Total</h4></td>
                                            <td class="fwb tsticky-bottom text-right">
                                                <p v-if="details.total_garments > details.garments_qty" class="text-red">{{ details.garments_qty }}</p>
                                                <p v-else>{{ details.garments_qty }}</p>
                                            </td>
                                            <td class="fwb tsticky-bottom">
                                                <p v-if="parseFloat(details.consumption) > parseFloat(details.cost_consumption)" class="text-red">{{ details.consumption }}</p>
                                                <p v-else>{{ details.consumption }}</p>
                                            </td>
                                            <td class="fwb tsticky-bottom">{{ details.pi_unit_price }}</td>
                                            <td class="fwb tsticky-bottom">

                                                <p >{{ details.total_pi_price }}</p>
                                            </td>
                                            <!-- <td class="fwb tsticky-bottom">{{ details.total_price_varia }}</td> -->
                                            <td class="fwb text-right tsticky-bottom">

                                                <p>{{ details.booking_qty }}</p>

                                            </td>
                                            <td class="text-left fwb tsticky-bottom">
                                                <p v-if="details.total_pi_req_qty > Math.round(details.booking_qty)" class="text-red">{{ details.pi_qty }}</p>
                                                <p v-else>{{ details.pi_qty }}</p>
                                            </td>

                                            <td class="text-right fwb tsticky-bottom">
                                                <p v-if="parseFloat(details.pi_value) > parseFloat(details.remaining_value)" class="text-red">{{ details.pi_value }}</p>
                                                <p v-else>{{ details.pi_value }}</p>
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
                        <div class='col-xs-12 col-sm-4'>
                            <div class="form-group has-float-label mb-0">
                                <textarea v-model="pi.remarks" id="remarks" class="form-control" rows="2"></textarea>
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
                                <input type="number" step="any" class="form-control" id="total-value" placeholder="Total Value" v-model="cal_summary.value" required  @input="totalValueChange()">
                                <label for="total-value"> Total Value</label>
                            </div>
                        </div>

                        <div class='col-sm-2 pr0'>
                            <div class="submit-invoice invoice-save-btn pull-right">
                                <button type="button" class="btn btn-outline-success" @click="formSubmit()"> <i class="fa fa-save"></i> Save</button>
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
        name: "PiInfoCopy",
        data() {
            return {
                url: window.location.origin,
                booking_supplier_id : '',
                garmentFlag: true,
                comsumptionFlag: true,
                priceFlag: true,
                qtyFlag: true,
                attachments:"",
                req_value: 0,
                cal_summary: {
                    qty: 0,
                    value: 0,
                    garment_qty: 0
                },
                block_pi:[],
                item_key:{},
                cancel_status:[{key:'Yes',value:'1'},{key:'No',value:'0'}],
                cancel:'0'
            }
        },
        props:['pi', 'pi_details', 'attributes', 'new_items','articles'],
        created(){
            setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
            setTimeout(function(){
                $('html, body').animate({
                    scrollTop: $("#booking-details").offset().top
                }, 2000);
            }, 400);
            this.pi.unit_id = parseInt(this.pi.unit_id);
            this.cancel = '0';
            // console.log(this.pi, this.pi_details, this.attributes)
            this.summaryCalChange();
        },
        watch: {
            new_items(){
                this.summaryCalChange();
            }
        },
        mounted() {

        },
        methods:{
            on_load_select_block_pi() {
                if (this.pi.block_pi_id) {

                   this.block_pi.forEach((val) => {
                        if (val.id == this.pi.block_pi_id) {
                            val.block_remaining_value = parseFloat(val.block_remaining_value ?? 0) + parseFloat(isNaN(this.cal_summary.value) ? 0 : this.cal_summary.value);
                            this.select_block_pi();
                        }
                    });
                }
            },
            select_block_pi() {
                if (this.pi.block_pi_id) {
                    const select_block_data = this.block_pi.find(({ id }) => id === this.pi.block_pi_id);
                    if(select_block_data){
                        this.pi.block_remaining_value = parseFloat(select_block_data.block_remaining_value ?? 0) - parseFloat(isNaN(this.cal_summary.value) ? 0 : this.cal_summary.value);
                    }else{
                        this.pi.block_remaining_value = 0;
                    }
                }
            },
            fileChange(e){
                this.attachments = e.target.files[0];
            },
            onLoadSummary(){
                this.cal_summary.qty = this.pi.total_pi_qty;
                this.cal_summary.value = this.pi.total_pi_value;
                let garmentQty = 0;
                let totalVa = 0;
                $.each(this.pi_details, function(index1, orderDeta) {
                    totalVa += parseFloat(orderDeta.pi_value);
                    garmentQty += parseFloat(orderDeta.garments_qty);
                });
                this.cal_summary.garment_qty = parseInt(garmentQty);
                this.req_value = parseFloat(totalVa).toFixed(2);
            },
            summaryCalChange(){
                let totalVa = 0;
                let totalQty = 0;
                let garmentQty = 0;
                $.each(this.pi_details, function(index1, orderDeta) {
                    totalVa += parseFloat(orderDeta.pi_value);
                    totalQty += parseFloat(orderDeta.pi_qty);
                    garmentQty += parseFloat(orderDeta.garments_qty);
                });
                this.cal_summary.qty = parseFloat(totalQty);
                this.cal_summary.value = parseFloat(totalVa).toFixed(2);
                this.cal_summary.garment_qty = parseInt(garmentQty);
                this.req_value = this.cal_summary.value;
                // this.select_block_pi();
            },
            changeGarmentQty(key, items, details){
                let garmentQty = 0;
                $.each(items, function(index, val){
                    if(val.garment_qty !== ''){
                        garmentQty += parseFloat(val.garment_qty);
                    }
                });
                details.garments_qty = garmentQty;
                this.changeConsumption(key, items, details);
            },
            changeConsumption(key, items, details){
                let item = items[key];
                let total = 0;
                let bookingConsum = 0;
                let bookingMaxQty = 0;
                let piQty = 0;
                let piValue = 0;
                let totalPrice = 0;
                $.each(items, function(index, val){
                    if(val.pi_unit_consumption !== ''){
                        val.pi_qty = Math.round(val.pi_unit_consumption*val.garment_qty);
                        if(details.uom_name === 'gross'){
                            val.pi_qty = parseFloat((val.pi_unit_consumption*val.garment_qty)/144).toFixed(2);
                        }
                        if(typeof details.increase_status !== 'undefined' && details.increase_status === 1){
                            $.each(details.buyer_items, function(index, el) {
                                let toQty = el.to_qty !== null?el.to_qty:100000;
                                if (val.pi_qty >= el.form_qty && val.pi_qty <= toQty) {
                                    val.pi_qty = parseFloat(val.pi_qty) + parseFloat(el.extra_qty);
                                    // break;
                                    return false;
                                }
                            });
                        }
                        val.total_pi_price = parseFloat(val.pi_price*val.pi_unit_consumption).toFixed(4);

                        val.pi_value = parseFloat(val.pi_price*val.pi_qty).toFixed(2);
                        total += parseFloat(parseFloat(val.pi_unit_consumption).toFixed(4));
                        totalPrice += parseFloat(val.total_pi_price);
                        piQty += parseFloat(val.pi_qty);
                        bookingMaxQty += parseFloat(val.bk_qty);
                        piValue += parseFloat(val.pi_value);
                    }
                });
                if(parseFloat(total) > 0){
                    details.consumption = parseFloat(parseFloat(total)/items.length).toFixed(4);
                }

                if(parseFloat(totalPrice) > 0){
                    details.total_pi_price = parseFloat(totalPrice/items.length).toFixed(4);
                }
                if(parseFloat(piQty) > 0){
                    if(details.uom_name === 'gross'){
                        details.pi_qty = parseFloat(piQty).toFixed(2);
                    }else{
                        details.pi_qty = Math.round(piQty);
                    }
                }

                if(parseFloat(piValue) > 0){
                    details.pi_value = parseFloat(parseFloat(piValue)).toFixed(2);
                }
                this.summaryCalChange();

            },
            changePrice(key, items, itemSum){
                // console.log(key, items, req, itemSum)
                let item = items[key];
                let total = 0;
                let piValue = 0;
                let totalPrice = 0;
                items[key].total_pi_price = parseFloat(items[key].pi_unit_consumption*items[key].pi_price).toFixed(4);
                items[key].pi_value = parseFloat(items[key].pi_price*items[key].pi_qty).toFixed(2);
                $.each(items, function(index, val){
                    if(val.pi_price !== ''){
                        total += parseFloat(parseFloat(val.pi_price).toFixed(4));
                        totalPrice += parseFloat(val.total_pi_price);
                        piValue += parseFloat(val.pi_value);
                    }
                });

                if(parseFloat(totalPrice) > 0){
                    itemSum.total_pi_price = parseFloat(parseFloat(totalPrice)/items.length).toFixed(4);
                }

                if(parseFloat(total) > 0){
                    itemSum.pi_unit_price = parseFloat(total/items.length).toFixed(4);
                }

                if(parseFloat(piValue) > 0){
                    itemSum.pi_value = parseFloat(piValue).toFixed(2);
                }
                this.summaryCalChange();
            },
            changeQty(key, items, itemSum){
                let item = items[key];
                item.pi_value = parseFloat(item.pi_price*item.pi_qty).toFixed(2);
                let piQty = 0;
                let piValue = 0;
                $.each(items, function(index, val){
                    if(val.pi_qty !== ''){
                        piQty += parseFloat(val.pi_qty);
                        piValue += parseFloat(val.pi_value);
                    }
                });
                if(itemSum.uom_name === 'gross'){
                    itemSum.pi_qty = parseFloat(piQty).toFixed(2)
                }else{
                    itemSum.pi_qty = Math.round(piQty);
                }
                // itemSum.pi_value = parseFloat(parseFloat(itemSum.pi_qty * itemSum.pi_unit_price)).toFixed(2);
                itemSum.pi_value = parseFloat(piValue).toFixed(2);
                this.summaryCalChange();
            },
            changeMultiConsumption(key, items, details){
                let item = items[key];
                let total = 0;
                let bookingConsum = 0;
                let bookingMaxQty = 0;
                let piQty = 0;
                let piValue = 0;
                let totalPrice = 0;
                let itemCount = 0;
                $.each(items, function(index, sitem){
                    $.each(sitem, function(index, val){
                        if(val.pi_unit_consumption !== ''){
                            itemCount += 1;
                            val.pi_qty = Math.round(val.pi_unit_consumption*val.garment_qty);
                            if(details.uom_name === 'gross'){
                                val.pi_qty = parseFloat((val.pi_unit_consumption*val.garment_qty)/144).toFixed(2);
                            }
                            val.total_pi_price = parseFloat(val.pi_price*val.pi_unit_consumption).toFixed(4);

                            val.pi_value = parseFloat(val.pi_price*val.pi_qty).toFixed(2);
                            total += parseFloat(parseFloat(val.pi_unit_consumption).toFixed(4));
                            totalPrice += parseFloat(val.total_pi_price);
                            piQty += parseFloat(val.pi_qty);
                            bookingMaxQty += parseFloat(val.bk_qty);
                            piValue += parseFloat(val.pi_value);
                        }
                    });
                });

                if(parseFloat(total) > 0){
                    details.consumption = parseFloat(parseFloat(total)/itemCount).toFixed(4);
                }
                // if(parseFloat(details.consumption) > parseFloat(details.bk_consumption)){
                //     $.notify("The PI consumption can't exceed the booking consumption!", 'error');
                //     this.comsumptionFlag = false;
                //     item.consumption_status = 'table-danger';
                // }else{
                //     this.comsumptionFlag = true;
                //     $.each(items, function(index, sitem){
                //         $.each(sitem, function(index, val){
                //             val.consumption_status = 'table-warning';
                //         });
                //     });

                // }
                if(parseFloat(totalPrice) > 0){
                    details.total_pi_price = parseFloat(totalPrice/itemCount).toFixed(4);
                }
                if(parseFloat(piQty) > 0){
                    if(details.uom_name === 'gross'){
                        details.pi_qty = parseFloat(piQty).toFixed(2);
                    }else{
                        details.pi_qty = Math.round(piQty);
                    }
                }

                if(parseFloat(piValue) > 0){
                    details.pi_value = parseFloat(parseFloat(piValue)).toFixed(2);
                }
                this.summaryCalChange();

            },
            changeMultiPrice(key, items, itemSum){
                // console.log(key, items, req, itemSum)
                let item = items[key];
                let total = 0;
                let piValue = 0;
                let totalPrice = 0;
                let itemCount = 0;
                $.each(items, function(index, sitem){
                    $.each(sitem, function(index, val){
                        if(val.pi_price !== ''){
                            itemCount += 1;
                            val.total_pi_price = parseFloat(val.pi_unit_consumption*val.pi_price).toFixed(4);

                            val.pi_value = parseFloat(val.pi_price*val.pi_qty).toFixed(2);
                            total += parseFloat(parseFloat(val.pi_price).toFixed(4));
                            totalPrice += parseFloat(val.total_pi_price);
                            piValue += parseFloat(val.pi_value);
                        }
                    });
                });

                if(parseFloat(totalPrice) > 0){
                    itemSum.total_pi_price = parseFloat(parseFloat(totalPrice)/itemCount).toFixed(4);


                }

                if(parseFloat(total) > 0){
                    itemSum.pi_unit_price = parseFloat(total/itemCount).toFixed(4);
                }

                if(parseFloat(piValue) > 0){
                    itemSum.pi_value = parseFloat(piValue).toFixed(2);
                }
                this.summaryCalChange();
            },
            changeMultiQty(key, multiItems, items, itemSum){
                let item = items[key];
                // if(parseFloat(item.pi_qty) > parseFloat(item.bk_qty)){
                //     $.notify("The PI qty can't exceed the booking required qty!", 'error');
                //     item.pi_qty = item.bk_qty;
                // }
                item.pi_value = parseFloat(item.pi_price*item.pi_qty).toFixed(2);
                let piQty = 0;
                let piValue = 0;
                $.each(multiItems, function(index, sitem){
                    $.each(sitem, function(index, val){
                        if(val.pi_qty !== ''){
                            piQty += parseFloat(val.pi_qty);
                            piValue += parseFloat(val.pi_value);
                        }
                    });
                });
                if(itemSum.uom_name === 'gross'){
                    itemSum.pi_qty = parseFloat(piQty).toFixed(2);
                }else{
                    itemSum.pi_qty = Math.round(piQty);
                }

                // itemSum.pi_value = parseFloat(parseFloat(itemSum.pi_qty * itemSum.pi_unit_price)).toFixed(2);
                itemSum.pi_value = parseFloat(piValue).toFixed(2);
                this.summaryCalChange();
            },
            changeSummary(item){
                item.pi_value = parseFloat(item.pi_unit_price * item.pi_qty).toFixed(2);
                this.summaryCalChange();
            },
            changeSinGarmentQty(item){
                this.changeSinConsumption(item);
            },
            changeSinConsumption(item){
                item.pi_qty = Math.round(item.consumption*item.garments_qty);

                if(item.uom_name === 'gross'){
                    item.pi_qty = parseFloat((item.consumption*item.garments_qty)/144).toFixed(2);
                }
                this.changeSummary(item);
            },
            changeSinPrice(item){
                item.total_pi_price = parseFloat(item.consumption*item.pi_unit_price).toFixed(4);
                this.changeSummary(item);
            },
            changeSinQty(item){
                this.changeSummary(item);
            },
            totalValueChange(){
                let dif = Math.abs(this.req_value - this.cal_summary.value);
                if(dif > 1){
                    this.cal_summary.value = this.req_value;
                    $.notify("The pi value can't difference <> 1", 'error');
                }
                this.select_block_pi();
            },
            formSubmit(){
                let flag = 0;
                if(!this.comsumptionFlag){
                    $.notify("The PI consumption can't exceed the booking consumption!", 'error');
                    flag = 1;
                }
                if(!this.garmentFlag){
                    $.notify("The garment qty can't exceed the costing garment qty!", 'error');
                    flag = 1;
                }
                if(!this.priceFlag){
                    $.notify("The PI price can't exceed the booking price!", 'error');
                    flag = 1;
                }
                if(!this.qtyFlag){
                    $.notify("The PI qty can't exceed the booking required qty!", 'error');
                    flag = 1;
                }
                /*if (this.pi.block_pi_id && this.pi.block_remaining_value<0) {
                    $.notify("The Block Remaining Value can't less than Zero!", 'error');
                    flag = 1;
                }*/
                if (this.pi.contract_id == null || this.pi.contract_id == '') {
                    $.notify("The Sales Contract is Required!", 'error');
                    flag = 1;
                }
                let over_booking_consumption = 0;
                let over_booking_value = 0;
                let article_missing = 0;
                Object.values(this.pi_details).forEach(details => {
                    if(parseInt(details.mr_cat_item_mcat_id) === 1 && (details.depends_on !== '' && parseInt(details.depends_on) === 1))
                    {
                        if(parseFloat(details.pi_value) > parseFloat(details.remaining_value))
                        {
                            // console.log(this.pi.remarks.trim())
                            if(this.pi.remarks.trim() == ""){
                                over_booking_value++;
                                $.notify(`The order ${details.order_code} pi value ${parseFloat(details.pi_value)} can't be greater then required value ${parseFloat(details.remaining_value)}! You can write and submit comments for valid reasons.`, 'error');
                            }
                        }
                        Object.values(details.po_size_details).forEach(item => {
                            if(!item.art_id)
                            {
                                article_missing++;
                                $.notify(`The order ${details.order_code} color ${item.color_name} article is required`,'error');
                            }
                        });
                        if(parseFloat(details.consumption) > parseFloat(details.cost_consumption))
                        {
                            over_booking_consumption++;
                            $.notify(`The order ${details.order_code} pi consumption ${parseFloat(details.consumption)} can't be greater then booking consumption ${parseFloat(details.cost_consumption)}!`, 'error');
                        }
                    }else if (parseInt(details.mr_cat_item_mcat_id) === 1 && (details.depends_on === '' || parseInt(details.depends_on) === 0)){
                        if(parseFloat(details.pi_value) > parseFloat(details.remaining_value))
                        {
                            if(this.pi.remarks.trim() == null){
                                over_booking_value++;
                                $.notify(`The order ${details.order_code} pi value ${parseFloat(details.pi_value)} can't be greater then required value ${parseFloat(details.remaining_value)}! You can write and submit comments for valid reasons.`, 'error');
                            }
                            
                        }
                        if(!details.art_id)
                        {
                            article_missing++;
                            $.notify(`The order ${details.order_code} article is required`,'error');
                        }

                        if(parseFloat(details.consumption) > parseFloat(details.cost_consumption))
                        {
                            over_booking_consumption++;
                            $.notify(`The order ${details.order_code} pi consumption ${parseFloat(details.consumption)} can't be greater then booking consumption ${parseFloat(details.cost_consumption)}!`, 'error');
                        }
                    }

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
                    let formData = new FormData();
                    let files = this.attachments;
                    formData.append("files", files);
                    const config = { headers: { "Content-Type": "multipart/form-data" } };
                    let res = this.cal_summary
                    res.pi = this.pi;
                    res.cancel_status = this.cancel;
                    res.pi_details = this.pi_details;
                    formData.append("res", JSON.stringify(res));
                    axios.post(this.url+'/merch/pi-revise-common-store', formData, config)
                    .then(response => {
                        $('.app-loader').hide();
                        console.log(response.data)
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
            refreshData(){
                let self = this;
                console.log(self.pi_details);
            }
        },
        mounted(){
            //
        }
    }
</script>
<style scoped>
    .fixed_making{
        height: calc(45vh);
        overflow: auto;
    }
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
        top: -16px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 5;
    }
</style>

<template>
    <div class="row">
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
        </div>
        <hr>
        <div class="col-md-12 px-0" style="overflow-x: auto;">
            <table class="table table-bordered table-fixed table-head table-sm table-quick">
                <thead>
                    <tr class="text-center sticky-head">
                        <th class="bg-primary text-white">Color</th>
                        <th class="bg-primary text-white">Garments <br>Qty</th>
                        <th class="bg-primary text-white">Shade</th>
                        <th class="bg-primary text-white">Brand</th>
                        <th class="bg-primary text-white">Tex</th>
                        <th class="bg-primary text-white">Consumption <br>(Meter)</th>
                        <th class="bg-primary text-white">Extra (%)</th>
                        <th class="bg-primary text-white">Unit Price</th>
                        <th class="bg-primary text-white">Required <br>Cone Qty</th>
                        <th class="bg-primary text-white">Stock Adjusted</th>
                        <th class="bg-primary text-white">PI Qty</th>
                        <th class="bg-primary text-white">Value</th>
                        <th class="bg-primary text-white">Stitch Position</th>
                        <th class="bg-primary text-white">Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <template v-for="(singleBom,i) in singleBoms">
                        <template  v-for="(orderData, j) in singleBom.orderDetails" >
                            <tr :key="i+'_'+j">
                                <td class="text-left sticky-head2" style="background: #dfffdf;border-right: 1px solid white;">
                                    <div class="color-panel" style="width: 150px;margin-top: 15px;">
                                        <v-expansion-panels>
                                            <v-expansion-panel>
                                                <v-expansion-panel-header
                                                >Available
                                                    Color
                                                </v-expansion-panel-header
                                                >
                                                <v-expansion-panel-content>
                                                    <div class="custom-control custom-checkbox custom-checkbox-color-check pl-5"
                                                        v-for="(color,c) in orderData.orderPo" :key="i+'_color_panel_'+j+'_'+c">
                                                        <template v-if="color.clr_id">
                                                            <input
                                                                type="checkbox"
                                                                v-model="color.checked"
                                                                :id="`available-color-${singleBom.id}-${i}-${j}-${color.clr_id}`"
                                                                checked="checked"
                                                                class="custom-control-input bg-primary sta"
                                                            />
                                                            <label
                                                                :for="`available-color-${singleBom.id}-${i}-${j}-${color.clr_id}`"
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
                                </td>
                                <td class="text-center sticky-head2" style="background: #dfffdf;border-right: 1px solid white;">
                                    <a class="font-weight-bold text-primary" data-toggle="tooltip" data-placement="top" title=""
                                    data-original-title="Total Garments Quantity"> {{ parseInt(singleBom.garments_qty) }}</a>
                                </td>
                                <td class="text-center sticky-head2" style="background: #dfffdf;border-right: 1px solid white;"><b>Order No:</b> {{singleBom.order_code}}</td>
                                <td class="text-center sticky-head2" style="background: #dfffdf;border-right: 1px solid white;">
                                    <v-select v-model="brand" :options="thread_brands" label="name"
                                        :reduce="(brand) => brand.id" @input="setGlobalBrand()"
                                        placeholder="Choose Brand..."
                                        style="width:180px;background:white;">
                                    </v-select>
                                </td>

                                <td class="text-left sticky-head2" style="background: #dfffdf;border-right: 1px solid white;">
                                    <b>Item Name:</b>{{singleBom.item_name}} &nbsp;&nbsp;&nbsp;&nbsp;
                                </td>
                                <td class="text-left sticky-head2" style="background: #dfffdf;border-right: 1px solid white;"></td>
                                <td class="text-left sticky-head2" style="background: #dfffdf;border-right: 1px solid white;">
                                    <input type="text" v-model="extra_pct" @input="setGlobalExtraPct()" class="form-control text-center bg-white">
                                </td>
                                <td class="text-left sticky-head2" colspan="3" style="background: #dfffdf;border-right: 1px solid white;"><b>Article:</b>{{singleBom.article_name}}</td>
                                <td class="text-center sticky-head2" style="background: #dfffdf;border-left: 1px solid white;border-right: 1px solid white;">
                                    <a class="font-weight-bold text-primary" data-toggle="tooltip" data-placement="top" title=""
                                    data-original-title="Total Booking Cone Qty">
                                        {{ parseInt(orderData.orderBom.total_booking_qty) }}</a>
                                </td>
                                <td class="text-center sticky-head2" style="background: #dfffdf;border-left: 1px solid white;">
                                    <a class="font-weight-bold text-primary" data-toggle="tooltip" data-placement="top" title=""
                                    data-original-title="Total Booking Value">
                                    {{ parseFloat(orderData.orderBom.total_booking_value).toFixed(2) }}</a>
                                </td>
                                <td colspan="2" class="text-center sticky-head2" style="background: #dfffdf;border-left: 1px solid white;"></td>
                            </tr>

                            <template v-for="(d, k) in orderData.orderPo">
                                <template v-if="d.checked">
                                    <template v-for="(shade,s) in d.shades">
                                        <template v-for="(tex, t) in shade.texes">
                                            <tr :key="i+'_'+j+'_'+k+'_'+s+'_'+t">
                                                <td v-if="s===0 && t===0" :rowspan="d.shades.flatMap(shade => shade.texes).length" :style="d.shades.flatMap(shade => shade.texes).length > 1 ? 'vertical-align: top;' : ''">
                                                    <p v-if="d.color_name">
                                                        <span v-if="booking_master.mr_buyer_b_id === '68'">{{ d.color_name }} | {{ d.remarks }} | {{ d.additional_color}}</span>
                                                        <span v-else>{{ d.color_name }}</span>
                                                    </p>
                                                    <p v-else>
                                                        <a data-toggle="tooltip" data-placement="top" title=""
                                                            data-original-title="Remove" @click="removeRow(orderData,k)">
                                                            <i class="fa fa-minus-square text-danger"
                                                                style="float:left;font-size:20px;"></i>
                                                        </a>
                                                    </p>
                                                </td>
                                                <td v-if="s===0 && t===0" :rowspan="d.shades.flatMap(shade => shade.texes).length" :style="d.shades.flatMap(shade => shade.texes).length > 1 ? 'vertical-align: top;' : ''">
                                                    <input type="text" v-model="d.qty" @input="calculateAll()" class="form-control text-center bg-white"
                                                            :id="`garment_qty_${i+'_'+j+'_'+k}`" style="width:100px;" ><!--Has Method-->
                                                </td>
                                                <td v-if="t===0" :rowspan="shade.texes.length" :style="shade.texes.length > 1 ? 'vertical-align: top;position: relative;' : 'position: relative;'">
                                                    <button type="button" class="btn btn-sm btn-outline-success add-more-icon" v-if="parseInt(s) === 0" :disabled="!d.qty" @click="addShade(d)">
                                                        <i class="fa fa-plus-square"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-danger add-more-icon" v-if="parseInt(s) !== 0"  @click="removeShade(d,s)">
                                                        <i class="fa fa-minus-square"></i>
                                                    </button>
                                                    <v-select v-model="shade.shade_id" :disabled="d.qty ? false : true" :options="shades"
                                                        label="shade_name" :reduce="shade => shade.id"
                                                        placeholder="Choose Shade..." :id="`item-thread-shade-${i+'_'+j+'_'+k+'_'+s}`"
                                                        style="width:130px;background:white;margin-left: 30px;">
                                                    </v-select>
                                                </td>
                                                <td style="position: relative;">
                                                    <v-select v-model="tex.brand" :disabled="!d.qty" :options="thread_brands" label="name"
                                                    :reduce="(brand) => brand.id"
                                                    placeholder="Choose Brand..." :id="`item-thread-brand-${i+'_'+j+'_'+k+'_'+s+'_'+t}`"
                                                    style="width:180px;background:white;">

                                                    </v-select>
                                                </td>
                                                <td style="position: relative;">

                                                    <button type="button" class="btn btn-sm btn-outline-success add-more-icon" v-if="parseInt(t) === 0" :disabled="!d.qty" @click="addTex(shade)">
                                                        <i class="fa fa-plus-square"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-danger add-more-icon" v-if="parseInt(t) !== 0"  @click="removeTex(shade,t)">
                                                        <i class="fa fa-minus-square"></i>
                                                    </button>
                                                    <v-select v-model="tex.tex_id" :disabled="tex.brand && d.qty ? false : true" :options="texes" label="tex_name_length"
                                                    :reduce="(tx) => tx.id" @input="setTexData(tex,singleBom.item_name,d)"
                                                    placeholder="Choose Tex..." :id="`item-tex-${i+'_'+j+'_'+k+'_'+t}`"
                                                    style="width:180px;background:white;margin:0 30px;">

                                                    </v-select>
                                                    <button type="button" class="btn btn-sm btn-warning add-more-icon" data-toggle="tooltip" :disabled="tex.tex_id && d.qty ? false : true" data-placement="top"
                                                    title="" data-original-title="Copy Tex" @click="copyTex(shade,tex)" style="position: absolute;top: 8px;left: 225px;">
                                                        <i class="fa fa-clone"></i>
                                                    </button>
                                                </td>
                                                <td>
                                                    <input type="text" :disabled="tex.tex_id ? false: true" v-model="tex.pi_unit_consumption" @input="setTexUnitConsumption(tex,d)" class="form-control text-right bg-white"
                                                            :id="`item-unit-consumption_${i+'_'+j+'_'+k+'_'+s+'_'+t}`">
                                                </td>
                                                <td>
                                                    <input type="text" :disabled="tex.tex_id && tex.pi_unit_consumption ? false: true" v-model="tex.percentage" @input="setTexPercentage(tex,d)" class="form-control text-center bg-white"
                                                            :id="`item-unit-consumption_${i+'_'+j+'_'+k+'_'+s+'_'+t}`" style="width: 60px;">
                                                </td>
                                                <td>
                                                    <input type="text" :disabled="tex.tex_id ? false: true" v-model="tex.pi_price" @input="setTexPrice(tex)" class="form-control text-right bg-white"
                                                            :id="`item-price_${i+'_'+j+'_'+k+'_'+s+'_'+t}`" style="width: 60px;">
                                                </td>
                                                <td class="text-center table-info">{{ tex.booking_req_qty }}</td>
                                                <td class="text-center table-warning">{{ tex.stock_booking_qty }}</td>
                                                <td :class="tex.pi_qty ? '' : 'table-danger'">
                                                    <input type="text" :disabled="tex.tex_id && tex.pi_unit_consumption ? false: true" v-model="tex.pi_qty" @input="setTexQty(tex)" class="form-control text-center bg-white"
                                                            :id="`item-req-qty_${i+'_'+j+'_'+k+'_'+s+'_'+t}`" style="width: 80px;">
                                                </td>
                                                <td class="text-right">{{ tex.pi_value }}</td>
                                                <td>
                                                    <input type="text" :disabled="tex.tex_id ? false: true" v-model="tex.stitch_position" class="form-control text-left bg-white"
                                                    :id="`stitch_position_${i+'_'+j+'_'+k+'_'+s+'_'+t}`" style="width:150px;">
                                                </td>
                                                <td>
                                                    <input type="text" :disabled="tex.tex_id ? false: true" v-model="tex.remarks" class="form-control text-left bg-white"
                                                    :id="`remarks_${i+'_'+j+'_'+k+'_'+s+'_'+t}`" style="width:150px;">
                                                </td>
                                            </tr>

                                        </template>
                                    </template>
                                </template>
                            </template>
                            <tr class="text-center active" :key="i+'_footer_'+j">
                                <td>
                                    <a class="d-none font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title=""
                                    data-original-title="Add More" @click="addMoreRow(orderData)">
                                        <i class="fa fa-plus-square text-primary" style="float:left;font-size:20px;"></i>
                                    </a>
                                    <b style="float:right;">Total</b>
                                </td>

                                <td class="text-center">
                                    <a class="font-weight-bold"
                                    :class="parseFloat(singleBom.total_garments_qty) > parseFloat(singleBom.garments_qty) ? 'text-danger' : 'text-dark'"
                                    data-toggle="tooltip" data-placement="top" title=""
                                    data-original-title="PI Garments Quantity">
                                        {{ parseInt(singleBom.total_garments_qty||0) }}</a>
                                </td>
                                <td colspan="8"></td>
                                <td class="text-center">
                                    <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title=""
                                    data-original-title="Total PI Cone Quantity">
                                        {{ parseInt(orderData.orderBom.total_pi_qty) }}</a>
                                </td>
                                <td class="text-right">
                                    <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title=""
                                    data-original-title="Total PI Value">
                                        {{ parseFloat(orderData.orderBom.total_pi_value).toFixed(2) }}</a>
                                </td>
                                <td colspan="2"></td>
                            </tr>
                        </template>
                </template>
                </tbody>
            </table>
        </div>
       <div class="col-md-12 mt-5">
            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-2 pr0">
                    <div class="form-group has-float-label mb-0">
                        <textarea v-model="inputs.remarks" id="remarks" class="form-control" rows="1"></textarea>
                        <label for="remarks">Remarks</label>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-2">
                    <div class="form-group has-float-label has-required mb-0">
                        <input type="number" class="form-control" id="total-garment-qty" placeholder=" Total Garment Qty"
                            :value="totalGarmentQty" readonly/>
                        <label for="total-garment-qty"> Total Garment Qty</label>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-2">
                    <div class="form-group has-float-label has-required mb-0">
                        <input type="number" class="form-control" id="totalPIQty" placeholder=" Total PI Qty"
                            :value="totalPiQty" readonly/>
                        <label for="totalPIQty"> Total PI Qty</label>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-2">
                    <div class="form-group has-float-label has-required mb-0">
                        <input type="number" class="form-control"
                            id="finalTotalPIValue"
                            placeholder=" Total PI Value"
                            v-model="totalPiValue"/>
                        <label for="finalTotalPIValue"> Total PI Value</label>
                    </div>
                </div>
                <div class='col-sm-12 col-md-2 pr-0' v-if="inputs.block_pi_id">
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

                <div class="pr0 text-right col-md-2">
                    <div class="submit-invoice invoice-save-btn pull-right">
                        <button type="button" class="btn btn-outline-success" @click="submitForm()"><i
                            class="fa fa-save"></i> Save
                        </button>
                    </div>
                </div>
            </div>
       </div>
    </div>
</template>

<script>
export default {
    name: "ThreadComponentIELibraryPI",
    props: ['singleBoms', 'shades', 'thread_brands', 'inputs','texes','booking_master','pi_categories','units','ship_modes'],
    data() {
        return {
            url: window.location.origin,
            brand: '',
            texCountArray: [0, 1],
            priceFlag: false,
            qtyFlag: false,
            po: {},
            attachments: "",
            garments_qty: 0,
            bookingInfo: {},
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
            alert_flag:false,
            max_allowed_pct:0.15,
            allStockData:[],
            extra_pct:null
        }
    },
    created() {
        setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
        this.calculateAll();
        this.blockPI();
    },
    mounted() {
        this.inputs.notify_unit_id = this.booking_master.notify_unit_id ? parseInt(this.booking_master.notify_unit_id) : null;
    },
    methods: {
        async blockPI()
        {
            await axios.get("/merch/get_block_pi/", {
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
            if (!this.inputs.notify_unit_id) {
                $.notify("The Notify Unit is Required!", 'error');
                flag = 1;
            }
            let count = 0;
            Object.values(this.singleBoms).forEach((singleBom) => {
                Object.values(singleBom.orderDetails).forEach((orderData) => {
                    Object.values(orderData.orderPo).forEach((po) => {
                        if (po.checked) {
                            Object.values(po.shades).forEach((shade) => {
                                Object.values(shade.texes).forEach((tex) => {
                                    if(tex.pi_qty <= 0 || tex.pi_value <= 0 || tex.pi_unit_consumption <= 0 || tex.pi_price <= 0)
                                    {
                                        count++;
                                        if(tex.pi_qty <= 0)
                                        {
                                            $.notify("Tex actual booking qty is required","error");
                                        }
                                        if(tex.pi_price <= 0)
                                        {
                                            $.notify("Tex booking price is required","error");
                                        }
                                        if(tex.pi_value <= 0)
                                        {
                                            $.notify("Tex booking value is required","error");
                                        }
                                        if(tex.pi_unit_consumption <= 0)
                                        {
                                            $.notify("Tex consumption is required","error");
                                        }

                                    }
                                });
                            });
                        }
                    });
                });
            });
            if(count > 0)
            {
                flag = 1;
            }
            if (flag === 0 && parseInt(this.totalPiQty) > 0) {
                let formData = new FormData();
                let files = this.attachments;
                this.inputs.pi_details = this.singleBoms;
                this.inputs.total_pi_qty = this.totalPiQty
                // this.inputs.total_booking_require_qty = this.totalBookingRequireQty
                this.inputs.total_pi_value = this.final_total_pi_value;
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
        addMoreRow(orderData)
        {
            const new_row = {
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
                shades:[
                    {
                        shade_id:null,
                        texes: [{
                            bk_price: null,
                            bk_qty: null,
                            bk_unit_consumption: null,
                            bk_value: null,
                            booking_req_qty: null,
                            brand: this.brand,
                            extra_qty: null,
                            length: null,
                            percentage:this.extra_pct ?? null,
                            pi_price: null,
                            pi_qty: null,
                            pi_unit_consumption: null,
                            pi_value: null,
                            remarks: null,
                            stitch_position: null,
                            stock_booking_qty: null,
                            tex_id: null,
                        }]
                    }
                ],
                texCount: 1,
                totalTexCount: 1,
                booking_consumption: 0,
                booking_unit_price: 0,
                variation_unit_price: 0,
                booking_value: 0,
                total_booking_price: 0,
                checked: true,
            };
            orderData.orderPo.push(new_row);
            setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
        },
        removeRow(orderData, index) {
            orderData.orderPo.splice(index, 1);
            this.calculateAll();
            $('.tooltip').remove();
        },
        addShade(d)
        {
            d.shades.push({
                shade_id:null,
                texes: [{
                    bk_price: null,
                    bk_qty: null,
                    bk_unit_consumption: null,
                    bk_value: null,
                    booking_req_qty: null,
                    brand: this.brand,
                    extra_qty: null,
                    length: null,
                    percentage:this.extra_pct ?? null,
                    pi_price: null,
                    pi_qty: null,
                    pi_unit_consumption: null,
                    pi_value: null,
                    remarks: null,
                    stitch_position: null,
                    stock_booking_qty: null,
                    tex_id: null,
                }]
            });
        },
        removeShade(d,index)
        {
            d.shades.splice(index,1);
            this.calculateAll();
        },
        addTex(po)
        {
            po.texes.push({
                brand: this.brand,
                    bk_price: null,
                    bk_qty: null,
                    bk_unit_consumption: null,
                    bk_value: null,
                    booking_req_qty: null,
                    brand: this.brand,
                    extra_qty: null,
                    length: null,
                    percentage:this.extra_pct ?? null,
                    pi_price: null,
                    pi_qty: null,
                    pi_unit_consumption: null,
                    pi_value: null,
                    remarks: null,
                    stitch_position: null,
                    stock_booking_qty: null,
                    tex_id: null,

                    

                });
        },
        removeTex(shade,index)
        {
            shade.texes.splice(index, 1);
            this.calculateAll();
            $('.tooltip').remove();
        },
        copyTex(po,tex)
        {
            let copy_tex = {...tex};
            copy_tex.tex_id = '';
            shade.texes.push(copy_tex);
            this.calculateAll();
        },
        setGlobalBrand()
        {
            Object.values(this.singleBoms).forEach((singleBom) => {
                Object.values(singleBom.orderDetails).forEach((orderData) => {
                    Object.values(orderData.orderPo).forEach((po) => {
                        Object.values(po.shades).forEach((shade) => {
                            Object.values(shade.texes).forEach((tex) => {
                                tex.brand = po.checked ? this.brand : '';
                            });
                        });
                    });
                });
            });
        },
        setGlobalExtraPct()
        {
            Object.values(this.singleBoms).forEach((singleBom) => {
                Object.values(singleBom.orderDetails).forEach((orderData) => {
                    Object.values(orderData.orderPo).forEach((po) => {
                        Object.values(po.shades).forEach((shade) => {
                            Object.values(shade.texes).forEach((tex) => {
                                if(po.checked)
                                {
                                    tex.percentage = Number(this.extra_pct||0);
                                    this.setTexPercentage(tex,po);
                                    // let extra_qty = parseFloat(tex.booking_req_qty) * (parseFloat(tex.percentage||0)/100);
                                    // extra_qty =  extra_qty < 1 && extra_qty > 0 ? 1 : Math.round(extra_qty);
                                    // tex.booking_req_qty = parseFloat(tex.booking_req_qty) - parseFloat(tex.extra_qty||0) + parseFloat(extra_qty);
                                    // tex.extra_qty = extra_qty;
                                    // tex.pi_qty  = parseFloat(tex.booking_req_qty) - parseFloat(tex.stock_booking_qty||0);
                                    // tex.pi_value = (parseFloat(tex.pi_qty) * parseFloat(tex.pi_price||0)).toFixed(2);
                                }
                            });
                        });
                    });
                });
            });
            this.calculateAll();
        },
        setTexData(tex,item_name,po)
        {
            const texData = this.texes.find(tx => parseInt(tx.id) === parseInt(tex.tex_id));
            tex.pi_unit_consumption = tex.pi_unit_consumption ? tex.pi_unit_consumption : '';
            tex.length = texData.length;
            tex.pi_price = tex.pi_price ? tex.pi_price : (item_name == 'Thread' ? parseFloat(texData.price||0) : parseFloat(texData.dcore_price||0));
            if(tex.pi_unit_consumption > 0)
            {
                this.setTexUnitConsumption(tex,po);
            }
            this.calculateAll();
        },

        setTexUnitConsumption(tex,po)
        {
            if (isNaN(tex.pi_unit_consumption) || parseFloat(tex.pi_unit_consumption) < 0) {
                tex.pi_unit_consumption = '';
                $.notify("Booking consumption must be numeric value and greater than 0!", 'error');
            }
            let qty = parseFloat(po.qty||0);
            // if (this.fields.buyer_id === '49') {
            //     qty = parseFloat(qty) + 100;
            //     const pct = this.gstar_range.find(r => qty >= r.min && (r.max === null || qty <= r.max))?.pct || 0;
            //     qty = Math.round(parseFloat(qty) + (parseFloat(qty) * parseFloat(pct)));
            // }
            const bk_qty = parseInt(tex.length) > 0 ? ((parseFloat(qty||0) * parseFloat(tex.pi_unit_consumption||0)) / parseInt(tex.length)) : 0;
            tex.booking_req_qty = bk_qty < 1 && bk_qty > 0 ? 1 : Math.round(bk_qty);
            if(parseFloat(tex.percentage) > 0)
            {
                let extra_qty = parseFloat(tex.booking_req_qty) * (parseFloat(tex.percentage)/100);
                extra_qty =  extra_qty < 1 && extra_qty > 0 ? 1 : Math.round(extra_qty);
                tex.booking_req_qty = parseFloat(tex.booking_req_qty) + parseFloat(extra_qty);
                tex.extra_qty = extra_qty;
            }
            tex.pi_qty  = parseFloat(tex.booking_req_qty) - parseFloat(tex.stock_booking_qty||0);
            // tex.booking_price = parseInt(tex.length) > 0 ? ((parseFloat(tex.unit_consumption) * parseFloat(tex.price||0)) / parseInt(tex.length)).toFixed(2) : 0;
            tex.pi_value = (parseFloat(tex.pi_qty) * parseFloat(tex.pi_price||0)).toFixed(2);
            this.calculateAll();
        },
        setTexPercentage(tex,po)
        {
            if (isNaN(tex.percentage) || parseFloat(tex.percentage) < 0) {
                tex.percentage = '';
                $.notify("Percentage must be numeric value and greater than 0!", 'error');
            }
             let qty = parseFloat(po.qty||0);
            const bk_qty = parseInt(tex.length) > 0 ? ((parseFloat(qty||0) * parseFloat(tex.pi_unit_consumption||0)) / parseInt(tex.length)) : 0;
            tex.booking_req_qty = bk_qty < 1 && bk_qty > 0 ? 1 : Math.round(bk_qty);
            console.log(tex);
            
            let extra_qty = parseFloat(tex.booking_req_qty) * (parseFloat(tex.percentage||0)/100);
            extra_qty =  extra_qty < 1 && extra_qty > 0 ? 1 : Math.round(extra_qty);
            tex.booking_req_qty = parseFloat(tex.booking_req_qty)  + parseFloat(extra_qty);
            tex.extra_qty = extra_qty;
            tex.pi_qty  = parseFloat(tex.booking_req_qty) - parseFloat(tex.stock_booking_qty||0);
            tex.pi_value = (parseFloat(tex.pi_qty) * parseFloat(tex.pi_price||0)).toFixed(2);
            this.calculateAll();
        },
        setTexPrice(tex)
        {
            tex.pi_value = (parseFloat(tex.pi_qty) * parseFloat(tex.pi_price||0)).toFixed(2);
            this.calculateAll();
        },
        setTexQty(tex)
        {
            tex.pi_value = (parseFloat(tex.pi_qty) * parseFloat(tex.pi_price||0)).toFixed(2);
            this.calculateAll();
        },
        calculateAll()
        {
            let [total_garments_qty,total_req_qty,total_value] = [0,0,0];
            Object.values(this.singleBoms).forEach((singleBom) => {
                let [bom_garments_qty,bom_req_qty,bom_value] = [0,0,0];
                Object.values(singleBom.orderDetails).forEach((orderData) => {
                    let [order_garments_qty,order_req_qty,order_value] = [0,0,0];
                    Object.values(orderData.orderPo).forEach((po) => {
                        if (po.checked) {
                            if ( parseInt(po.qty) > 0 && po.color_name) {
                                order_garments_qty +=  parseInt(po.qty||0);
                                total_garments_qty +=  parseInt(po.qty||0);
                                bom_garments_qty +=  parseInt(po.qty||0);
                            }


                            Object.values(po.shades).forEach((shade) => {
                                Object.values(shade.texes).forEach((tex) => {
                                    if(tex.tex_id){
                                        order_req_qty += parseInt(tex.pi_qty||0);
                                        total_req_qty += parseInt(tex.pi_qty||0);
                                        bom_req_qty += parseInt(tex.pi_qty||0);
                                        order_value += parseFloat(tex.pi_value||0);
                                        total_value += parseFloat(tex.pi_value||0);
                                        bom_value += parseFloat(tex.pi_value||0);
                                    }
                                });
                            });
                        }
                    });
                    orderData.total_req_qty = order_req_qty;
                    orderData.total_pi_req_qty = order_req_qty;
                    orderData.total_pi_value = order_value;
                    orderData.orderBom.garments_qty = order_garments_qty;
                    orderData.orderBom.total_pi_qty = order_req_qty;
                    orderData.orderBom.total_pi_value = order_value;
                });
                singleBom.pi_qty = bom_req_qty;
                singleBom.total_value = bom_value;
                if (parseFloat(bom_garments_qty) > parseFloat(singleBom.garments_qty)) {
                    $.notify("Booking garments quantity must less than or equal order garments quantity!", 'error');
                } else {
                    singleBom.total_garments_qty = bom_garments_qty;
                }
            });
            this.totalGarmentQty = total_garments_qty;

        }
    },
    computed: {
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
.report-section-fixed {
    height: calc(100vh - 200px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}
.sticky-head{
    position: sticky;
    top: 0;
    background: #089bab;
}
.sticky-head2{
    position: sticky;
    top: 50px;
    background: #dfffdf;
    z-index: 999;
}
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
    top: 8px;
    left: 3px;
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
.v-expansion-panel-header{
    margin-bottom: 0 !important;
}
</style>

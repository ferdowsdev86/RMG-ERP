<template>
    <div class="table-wraper">
        <div class="col-md-12 px-0 ">
            <table class="table table-bordered table-fixed table-head table-sm table-quick" >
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
                        <th class="bg-primary text-white">Stock Available<br> Cone Qty</th>
                        <th class="bg-primary text-white">Stock Order</th>
                        <th class="bg-primary text-white">Stock Adjusted</th>
                        <th class="bg-primary text-white">Actual <br>Booking Qty</th>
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
                                <td class="text-left sticky-head2" colspan="9" style="background: #dfffdf;border-right: 1px solid white;"><b>Article:</b>{{singleBom.article_name}}</td>
                            </tr>
                            <template v-for="(d, k) in orderData.orderPo">
                                <template v-if="d.checked">
                                    <template v-for="(shade,s) in d.shades">
                                        <template v-for="(tex, t) in shade.texes">
                                            <tr :key="i+'_'+j+'_'+k+'_'+s+'_'+t">

                                                <td v-if="s===0 && t===0" :rowspan="d.shades.flatMap(shade => shade.texes).length" :style="d.shades.flatMap(shade => shade.texes).length > 1 ? 'vertical-align: top;' : ''">
                                                    <p v-if="d.color_name">
                                                        <span v-if="fields.buyer_id === '68'">{{ d.color_name }} | {{ d.remarks }} | {{ d.additional_color}}</span>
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
                                                <td v-if="s===0&&t===0" :rowspan="d.shades.flatMap(shade => shade.texes).length" :style="d.shades.flatMap(shade => shade.texes).length > 1 ? 'vertical-align: top;' : ''">
                                                    <input type="text" v-model="d.qty" @input="gmtCalculation(d)" class="form-control text-center bg-white"
                                                            :id="`garment_qty_${i+'_'+j+'_'+k}`" style="width:100px;" >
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
                                                    <input type="text" :disabled="tex.tex_id ? false: true" v-model="tex.unit_consumption" @input="setTexUnitConsumption(tex,d)" class="form-control text-right bg-white"
                                                            :id="`item-unit-consumption_${i+'_'+j+'_'+k+'_'+s+'_'+t}`">
                                                </td>
                                                <td>
                                                    <input type="text" :disabled="tex.tex_id && tex.unit_consumption ? false: true" v-model="tex.percentage" @input="setTexPercentage(tex,d)" class="form-control text-center bg-white"
                                                            :id="`item-unit-consumption_${i+'_'+j+'_'+k+'_'+s+'_'+t}`" style="width: 60px;">
                                                </td>
                                                <td>
                                                    <input type="text" :disabled="tex.tex_id ? false: true" v-model="tex.price" @input="setTexPrice(tex)" class="form-control text-right bg-white"
                                                            :id="`item-price_${i+'_'+j+'_'+k+'_'+s+'_'+t}`" style="width: 60px;">
                                                </td>
                                                <td class="text-center table-info">{{ tex.booking_req_qty }}</td>
                                                <td class="text-center table-warning">{{ tex.stock_qty }}</td>
                                                <td class="text-center">{{ tex.stock_data.length > 0 ? tex.stock_data.map(st => st.order_code).join(', ') : null}}</td>
                                                <td>
                                                    <input type="text" :disabled="tex.tex_id && tex.unit_consumption && parseFloat(tex.stock_qty) > 0 ? false: true" v-model="tex.stock_booking_qty" @input="stockBookingQty(tex)" class="form-control text-center bg-white"
                                                            :id="`stock_booking_qty_${i+'_'+j+'_'+k+'_'+s+'_'+t}`" style="width: 80px;">
                                                </td>
                                                <td :class="tex.req_qty ? '' : 'table-danger'">
                                                    <input type="text" :disabled="tex.tex_id && tex.unit_consumption ? false: true" v-model="tex.req_qty" @input="setTexQty(tex)" class="form-control text-center bg-white"
                                                            :id="`item-req-qty_${i+'_'+j+'_'+k+'_'+s+'_'+t}`" style="width: 80px;">
                                                </td>
                                                <td class="text-right">{{ tex.total_value }}</td>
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
                                    <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title=""
                                    data-original-title="Add More" @click="addMoreRow(orderData)">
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
                                <td colspan="10"></td>
                                <td class="text-center">
                                    <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title=""
                                    data-original-title="Total Booking Cone Quantity">
                                        {{ parseInt(orderData.orderBom.total_booking_qty) }}</a>
                                </td>
                                <td class="text-right">
                                    <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title=""
                                    data-original-title="Total Booking Value">
                                        {{ parseFloat(orderData.orderBom.total_booking_value).toFixed(2) }}</a>
                                </td>
                                <td colspan="2"></td>
                            </tr>
                        </template>
                </template>
                </tbody>
            </table>
        </div>
        <div class="row mt-5">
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
            <div class='col-sm-2' v-if="typeof fields.supplier_type != 'undefined' && fields.supplier_type == 'Local'">
                <div class="custom-control custom-checkbox custom-control-inline move-checkbox" >
                    <input type="checkbox" class="custom-control-input" id="auto-pi-create" v-model="fields.auto_pi">
                    <label class="custom-control-label control-labelbox text-red" for="auto-pi-create" style="padding-left:22px;">Generate auto PI & send to store</label>
                </div>
            </div>
            <div  class="col-sm-12">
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
    name: "ThreadComponentIELibraryEdit",
    props: ['singleBoms', 'shades', 'thread_brands', 'fields','texes','booking_master'],
    data() {
        return {
            brand: '',
            texCountArray: [0, 1],
            priceFlag: false,
            qtyFlag: false,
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
            extra_pct:null
        }
    },
    created() {
        setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
        this.bookingInfo.shipment_date = this.fields.shipment_date;
        this.bookingInfo.remarks = this.fields.remarks;
        this.fetchAllStockData();
    },
    mounted() {
        this.bookingInfo.notify_unit_id = this.booking_master.notify_unit_id ? parseInt(this.booking_master.notify_unit_id) : null;
    },
    methods: {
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
                this.calculateAll();
            })
            .catch(error => {
                console.error('Error fetching tex data:', error);
            });
        },
        submitForm() {

            let flag = 0;

            if(typeof this.fields.auto_pi != 'undefined' && this.fields.auto_pi != '' && this.fields.auto_pi === true){
                if (confirm("Are you sure you want to create auto PI?")) {
                    flag = 0;
                }else{
                    flag = 1;
                }
            }
            if(!this.bookingInfo.notify_unit_id)
            {
                $.notify("Please seelct notify unit", 'error');
                flag = 1;
            }
            let count = 0;
            Object.values(this.singleBoms).forEach((singleBom) => {
                Object.values(singleBom.orderDetails).forEach((orderData) => {
                    Object.values(orderData.orderPo).forEach((po) => {
                        if (po.checked) {
                            Object.values(po.shades).forEach((shade) => {
                                Object.values(shade.texes).forEach((tex) => {
                                    if(tex.req_qty <= 0 || tex.total_value <= 0 || tex.unit_consumption <= 0 || tex.price <= 0)
                                    {
                                        count++;
                                        if(tex.req_qty <= 0)
                                        {
                                            $.notify("Tex actual booking qty is required","error");
                                        }
                                        if(tex.price <= 0)
                                        {
                                            $.notify("Tex booking price is required","error");
                                        }
                                        if(tex.total_value <= 0)
                                        {
                                            $.notify("Tex booking value is required","error");
                                        }
                                        if(tex.unit_consumption <= 0)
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
            if(flag === 0){
                this.bookingInfo.totalBookingQty = this.totalBookingQty
                this.bookingInfo.totalBookingRequireQty = this.totalBookingRequireQty
                this.bookingInfo.totalBookingValue = this.final_total_booking_value
                this.bookingInfo.singleBoms = this.singleBoms
                this.$emit("submitForm", this.bookingInfo);
            }else{
                $.notify("Something wrong, please try again", 'error');
            }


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
                        Object.values(shade.texes).forEach(t => {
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
                            brand: this.brand,
                            tex_id: "",
                            length: "",
                            remarks: "",
                            unit_consumption: "",
                            stitch_position: null,
                            percentage: this.extra_pct ??  null,
                            req_qty: null,
                            extra_qty: null,
                            booking_req_qty: null,
                            price: null,
                            total_value: null,
                            stock_data: [],
                            stock_qty: 0,
                            stock_booking_qty: 0,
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
                    brand: this.brand,
                    tex_id: "",
                    length: "",
                    remarks: "",
                    unit_consumption: "",
                    stitch_position: null,
                    percentage: this.extra_pct ??  null,
                    req_qty: null,
                    extra_qty: null,
                    booking_req_qty: null,
                    price: null,
                    total_value: null,
                    stock_data: [],
                    stock_qty: 0,
                    stock_booking_qty: 0,
                }]
            });
        },
        removeShade(d,index)
        {
            d.shades.splice(index,1);
            this.calculateAll();
        },
        addTex(shade)
        {
            shade.texes.push({
                brand: this.brand,
                tex_id: "",
                length: "",
                remarks: "",
                unit_consumption: "",
                stitch_position: null,
                percentage: this.extra_pct ??  null,
                req_qty: null,
                extra_qty: null,
                booking_req_qty: null,
                price: null,
                total_value: null,
                stock_data: [],
                stock_qty: 0,
                stock_booking_qty: 0,
            });
        },
        removeTex(shade,index)
        {
            shade.texes.splice(index, 1);
            this.calculateAll();
            $('.tooltip').remove();
        },
        copyTex(shade,tex)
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
                                    tex.percentage = this.extra_pct;
                                    this.setTexPercentage(tex,po);
                                    // let extra_qty = parseFloat(tex.booking_req_qty) * (parseFloat(tex.percentage||0)/100);
                                    // extra_qty =  extra_qty < 1 && extra_qty > 0 ? 1 : Math.round(extra_qty);
                                    // tex.booking_req_qty = parseFloat(tex.booking_req_qty) - parseFloat(tex.extra_qty||0) + parseFloat(extra_qty);
                                    // tex.extra_qty = extra_qty;
                                    // tex.req_qty  = parseFloat(tex.booking_req_qty) - parseFloat(tex.stock_booking_qty||0);
                                    // tex.total_value = (parseFloat(tex.req_qty) * parseFloat(tex.price||0)).toFixed(2);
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
            tex.unit_consumption = tex.unit_consumption ? tex.unit_consumption : '';
            tex.length = texData.length;
            tex.price = tex.price ? tex.price : (item_name == 'Thread' ? parseFloat(texData.price||0) : parseFloat(texData.dcore_price||0));
            if(tex.unit_consumption > 0)
            {
                this.setTexUnitConsumption(tex,po);
            }
            this.calculateAll();
        },
        setTexUnitConsumption(tex,po)
        {
            if (isNaN(tex.unit_consumption) || parseFloat(tex.unit_consumption) < 0) {
                tex.unit_consumption = '';
                $.notify("Booking consumption must be numeric value and greater than 0!", 'error');
            }
            let qty = parseFloat(po.qty||0);
            // if (this.fields.buyer_id === '49') {
            //     qty = parseFloat(qty) + 100;
            //     const pct = this.gstar_range.find(r => qty >= r.min && (r.max === null || qty <= r.max))?.pct || 0;
            //     qty = Math.round(parseFloat(qty) + (parseFloat(qty) * parseFloat(pct)));
            // }
            const bk_qty = parseInt(tex.length) > 0 ? ((parseFloat(qty||0) * parseFloat(tex.unit_consumption||0)) / parseInt(tex.length)) : 0;
            tex.booking_req_qty = bk_qty < 1 && bk_qty > 0 ? 1 : Math.round(bk_qty);
            if(parseFloat(tex.percentage) > 0)
            {
                let extra_qty = parseFloat(tex.booking_req_qty) * (parseFloat(tex.percentage)/100);
                extra_qty =  extra_qty < 1 && extra_qty > 0 ? 1 : Math.round(extra_qty);
                tex.booking_req_qty = parseFloat(tex.booking_req_qty) - parseFloat(extra_qty);
                tex.extra_qty = extra_qty;
            }
            tex.req_qty  = parseFloat(tex.booking_req_qty) - parseFloat(tex.stock_booking_qty||0);
            // tex.booking_price = parseInt(tex.length) > 0 ? ((parseFloat(tex.unit_consumption) * parseFloat(tex.price||0)) / parseInt(tex.length)).toFixed(2) : 0;
            tex.total_value = (parseFloat(tex.req_qty) * parseFloat(tex.price||0)).toFixed(2);
            this.calculateAll();
        },
        setTexPercentage(tex,po)
        {
            if (isNaN(tex.percentage) || parseFloat(tex.percentage) < 0) {
                tex.percentage = '';
                $.notify("Percentage must be numeric value and greater than 0!", 'error');
            }
             let qty = parseFloat(po.qty||0);
            const bk_qty = parseInt(tex.length) > 0 ? ((parseFloat(qty||0) * parseFloat(tex.unit_consumption||0)) / parseInt(tex.length)) : 0;
            tex.booking_req_qty = bk_qty < 1 && bk_qty > 0 ? 1 : Math.round(bk_qty);

            let extra_qty = parseFloat(tex.booking_req_qty) * (parseFloat(tex.percentage||0)/100);
            extra_qty =  extra_qty < 1 && extra_qty > 0 ? 1 : Math.round(extra_qty);
            tex.booking_req_qty = parseFloat(tex.booking_req_qty) + parseFloat(extra_qty);
            tex.extra_qty = extra_qty;
            tex.req_qty  = parseFloat(tex.booking_req_qty) - parseFloat(tex.stock_booking_qty||0);
            tex.total_value = (parseFloat(tex.req_qty) * parseFloat(tex.price||0)).toFixed(2);
            this.calculateAll();
        },
        setTexPrice(tex)
        {
            tex.total_value = (parseFloat(tex.req_qty) * parseFloat(tex.price||0)).toFixed(2);
            this.calculateAll();
        },
        setTexQty(tex)
        {
            tex.total_value = (parseFloat(tex.req_qty) * parseFloat(tex.price||0)).toFixed(2);
            this.calculateAll();
        },
        stockBookingQty(tex)
        {
            if(parseFloat(tex.stock_booking_qty||0) > parseFloat(tex.stock_qty))
            {
                tex.stock_booking_qty = tex.stock_qty;
                $.notify('Stock booking quantity cannot exceed the available stock quantity','error');
            }
            if(parseFloat(tex.stock_booking_qty||0) >= parseFloat(tex.booking_req_qty))
            {
                tex.req_qty = 0;
            }else{
                tex.req_qty = parseFloat(tex.booking_req_qty) - parseFloat(tex.stock_booking_qty||0);
            }
            tex.total_value = (parseFloat(tex.req_qty||0) * parseFloat(tex.price)).toFixed(2);
            this.calculateAll();
        },
        calculateAll()
        {
            let [total_garments_qty,total_req_qty,total_value] = [0,0,0];
            let stock_data = JSON.parse(JSON.stringify(this.allStockData));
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
                                        order_req_qty += parseInt(tex.req_qty||0);
                                        total_req_qty += parseInt(tex.req_qty||0);
                                        bom_req_qty += parseInt(tex.req_qty||0);
                                        order_value += parseFloat(tex.total_value||0);
                                        total_value += parseFloat(tex.total_value||0);
                                        bom_value += parseFloat(tex.total_value||0);
                                        //Update Stock Remaining Qty
                                        let stock = stock_data?.[`${shade.shade_id}_${tex.tex_id}_${tex.brand}`] || [];
                                        let stock_qty = 0;
                                        if(tex.stock_data.length > 0)
                                        {
                                            // tex.stock_data.forEach(item => {
                                            //     const st_item = stock?.stock_data.find(st => parseInt(st.id) === parseInt(item.id));
                                            //     if(st_item)
                                            //     {
                                            //         item.stock = parseFloat(st_item.stock||0) + parseFloat(item.booking_qty||0);
                                            //     }
                                            // });
                                            const missingStockData = stock?.stock_data.filter(st =>
                                                !tex.stock_data.some(item => parseInt(item.id) === parseInt(st.id))
                                            );
                                            tex.stock_data.push(...missingStockData);
                                            // t.stock_qty = t.stock_data.reduce((total,{stock}) => parseFloat(total)  +parseFloat(stock||0),0);
                                            stock_qty = parseFloat(stock?.stock_qty || 0)+parseFloat(tex.prev_stock_booking_qty);
                                            tex.stock_qty = stock_qty;
                                        }else{
                                            stock_qty = stock?.stock_qty || 0;
                                            tex.stock_qty = stock_qty;
                                            tex.stock_data = stock?.stock_data || [];
                                        }

                                        if(parseFloat(stock_qty) > 0 && parseFloat(tex.stock_booking_qty) > 0)
                                        {
                                            stock_data[`${shade.shade_id}_${tex.tex_id}_${tex.brand}`].stock_qty = parseFloat(stock_qty) - parseFloat(tex.stock_booking_qty);
                                        }
                                    }
                                });
                            });
                        }
                    });
                    orderData.total_req_qty = order_req_qty;
                    orderData.total_book_req_qty = order_req_qty;
                    orderData.total_book_max_req_qty = order_req_qty;
                    orderData.total_req_value = order_value;
                    orderData.total_book_value = order_value;
                    orderData.orderBom.total_booking_qty = order_req_qty;
                    orderData.orderBom.total_booking_require_qty = order_req_qty;
                    orderData.orderBom.total_booking_value = order_value;
                });
                singleBom.total_booking_qty = bom_req_qty;
                singleBom.total_booking_value = bom_value;
                if (parseFloat(bom_garments_qty) > parseFloat(singleBom.garments_qty)) {
                    $.notify("Booking garments quantity must less than or equal order garments quantity!", 'error');
                } else {
                    singleBom.total_garments_qty = bom_garments_qty;
                }
            });
            this.totalGarmentQty = total_garments_qty;

        },
        gmtCalculation(po)
        {
            // let [total_garments_qty,total_req_qty,total_value] = [0,0,0];
            let stock_data = JSON.parse(JSON.stringify(this.allStockData));
            // Object.values(this.singleBoms).forEach((singleBom) => {
            //     let [bom_garments_qty,bom_req_qty,bom_value] = [0,0,0];
            //     Object.values(singleBom.orderDetails).forEach((orderData) => {
            //         let [order_garments_qty,order_req_qty,order_value] = [0,0,0];
            //         Object.values(orderData.orderPo).forEach((po) => {
                        if (po.checked) {
                            // if ( parseInt(po.qty) > 0 && po.color_name) {
                            //     order_garments_qty +=  parseInt(po.qty||0);
                            //     total_garments_qty +=  parseInt(po.qty||0);
                            //     bom_garments_qty +=  parseInt(po.qty||0);
                            // }
                            Object.values(po.shades).forEach((shade) => {
                                Object.values(shade.texes).forEach((tex) => {
                                    if(tex.tex_id){
                                        let qty = parseFloat(po.qty||0);
                                        // if (this.fields.buyer_id === '49') {
                                        //     qty = parseFloat(qty) + 100;
                                        //     const pct = this.gstar_range.find(r => qty >= r.min && (r.max === null || qty <= r.max))?.pct || 0;
                                        //     qty = Math.round(parseFloat(qty) + (parseFloat(qty) * parseFloat(pct)));
                                        // }
                                        const bk_qty = parseInt(tex.length) > 0 ? ((parseFloat(qty||0) * parseFloat(tex.unit_consumption||0)) / parseInt(tex.length)) : 0;
                                        tex.booking_req_qty = bk_qty < 1 && bk_qty > 0 ? 1 : Math.round(bk_qty);
                                        if(parseFloat(tex.percentage) > 0)
                                        {
                                            let extra_qty = parseFloat(tex.booking_req_qty) * (parseFloat(tex.percentage)/100);
                                            extra_qty =  extra_qty < 1 && extra_qty > 0 ? 1 : Math.round(extra_qty);
                                            tex.booking_req_qty = parseFloat(tex.booking_req_qty) + parseFloat(extra_qty);
                                            tex.extra_qty = extra_qty;
                                        }
                                        tex.req_qty  = parseFloat(tex.booking_req_qty) - parseFloat(tex.stock_booking_qty||0);
                                        // tex.booking_price = parseInt(tex.length) > 0 ? ((parseFloat(tex.unit_consumption) * parseFloat(tex.price||0)) / parseInt(tex.length)).toFixed(2) : 0;
                                        tex.total_value = (parseFloat(tex.req_qty) * parseFloat(tex.price||0)).toFixed(2);
                                        // order_req_qty += parseInt(tex.req_qty||0);
                                        // total_req_qty += parseInt(tex.req_qty||0);
                                        // bom_req_qty += parseInt(tex.req_qty||0);
                                        // order_value += parseFloat(tex.total_value||0);
                                        // total_value += parseFloat(tex.total_value||0);
                                        // bom_value += parseFloat(tex.total_value||0);
                                        //Update Stock Remaining Qty
                                        let stock = stock_data?.[`${shade.shade_id}_${tex.tex_id}_${tex.brand}`] || [];
                                        let stock_qty = 0;
                                        if(tex.stock_data.length > 0)
                                        {
                                            // tex.stock_data.forEach(item => {
                                            //     const st_item = stock?.stock_data.find(st => parseInt(st.id) === parseInt(item.id));
                                            //     if(st_item)
                                            //     {
                                            //         item.stock = parseFloat(st_item.stock||0) + parseFloat(item.booking_qty||0);
                                            //     }
                                            // });
                                            const missingStockData = stock?.stock_data.filter(st =>
                                                !tex.stock_data.some(item => parseInt(item.id) === parseInt(st.id))
                                            );
                                            tex.stock_data.push(...missingStockData);
                                            // t.stock_qty = t.stock_data.reduce((total,{stock}) => parseFloat(total)  +parseFloat(stock||0),0);
                                            stock_qty = parseFloat(stock?.stock_qty || 0)+parseFloat(tex.prev_stock_booking_qty);
                                            tex.stock_qty = stock_qty;
                                        }else{
                                            stock_qty = stock?.stock_qty || 0;
                                            tex.stock_qty = stock_qty;
                                            tex.stock_data = stock?.stock_data || [];
                                        }

                                        if(parseFloat(stock_qty) > 0 && parseFloat(tex.stock_booking_qty) > 0)
                                        {
                                            stock_data[`${shade.shade_id}_${tex.tex_id}_${tex.brand}`].stock_qty = parseFloat(stock_qty) - parseFloat(tex.stock_booking_qty);
                                        }
                                    }
                                });
                            });
                        }
            //         });
            //         orderData.total_req_qty = order_req_qty;
            //         orderData.total_book_req_qty = order_req_qty;
            //         orderData.total_book_max_req_qty = order_req_qty;
            //         orderData.total_req_value = order_value;
            //         orderData.total_book_value = order_value;
            //         orderData.orderBom.total_booking_qty = order_req_qty;
            //         orderData.orderBom.total_booking_require_qty = order_req_qty;
            //         orderData.orderBom.total_booking_value = order_value;
            //     });
            //     singleBom.total_booking_qty = bom_req_qty;
            //     singleBom.total_booking_value = bom_value;
            //     if (parseFloat(bom_garments_qty) > parseFloat(singleBom.garments_qty)) {
            //         $.notify("Booking garments quantity must less than or equal order garments quantity!", 'error');
            //     } else {
            //         singleBom.total_garments_qty = bom_garments_qty;
            //     }
            // });
            // this.totalGarmentQty = total_garments_qty;
            this.calculateAll();

        }
    },
    computed: {
        totalBookingQty() {
            return parseInt(Math.round(this.singleBoms.reduce((total, singleBom, index) => total + singleBom.orderDetails[0].orderBom.total_booking_qty, 0)))
        },
        totalBookingRequireQty() {
            return parseInt(Math.round(this.singleBoms.reduce((total, singleBom, index) => total + singleBom.orderDetails[0].orderBom.total_booking_require_qty, 0)))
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
</style>

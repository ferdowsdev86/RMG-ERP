<template>
    <div class="col-md-12">
        <div class="row">
            <div class='col-sm-2'>
                <div class="form-group has-float-label">
                    <input type="text" class="form-control" id="order-no" :value="singleBom.order_code" placeholder="Order No" autocomplete="off" readonly>
                    <label for="order-no">Order No</label>
                </div>
            </div>
            <div class='col-sm-2'>
                <div class="form-group has-float-label">
                    <input type="text" class="form-control" id="item-name" :value="singleBom.item_name" placeholder="Item Name" readonly>
                    <label for="item-name">Item Name</label>
                </div>
            </div>
            
            <div class='col-sm-4'>
                <div class="form-group has-float-label">
                    <input type="text" class="form-control" id="article" :value="singleBom.article_name" placeholder="Article" readonly>
                    <label for="article">Article </label>
                </div>
            </div>
        </div>
        <div class='row'>
            <table class="table table-bordered table-fixed table-head table-quick" id="itemList">

                <tbody class="xyz-body" v-for="(orderDeta, k) in singleBom.orderDetails" style="position:relative;">
                    <tr class="active">
                        <td class="sticky-heading table-warning" style="width:200px;">
                            <v-select v-model="brand" :options="threadBrands" @input="setTexBrand(orderDeta)" placeholder="Choose Brand..." id="item-thread-brand" style="width:200px;background:white;">
                            
                            </v-select> 
                        </td>
                        <td class="text-center">
                            <a class="font-weight-bold text-primary" data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Garments Quantity" > {{ parseFloat(singleBom.garments_qty).toFixed(4) }}</a>
                        </td>
                        <td></td>
                        <td class="text-center sticky-heading" :colspan="singleBom.orderDetails[0].orderPo[0].totalTexCount">
                        <a class="font-weight-bold text-primary" data-toggle="tooltip" data-placement="top" title="" data-original-title="Unit Consumption" > {{ parseFloat(singleBom.consumption) + parseFloat(singleBom.extra_qty) }}</a>
                        </td>
                        <td class="text-center sticky-heading">
                            <a class="font-weight-bold text-primary" data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Order Price" > {{ parseFloat(orderDeta.orderBom.total_price).toFixed(4) }}</a>
                        </td>
                        <td class="text-center sticky-heading">
                            <a class="font-weight-bold text-primary" data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Order Value" > {{ parseFloat(orderDeta.orderBom.total_req_value).toFixed(4) }}</a>
                        </td>
                        
                    </tr>
                    <tr class="bg-primary">
                        <td class="text-center font-weight-bold sticky-heading">Color</td>
                        <td class="text-center font-weight-bold sticky-heading" style="width:110px;">Garment Qty</td>
                        <td class="text-center font-weight-bold sticky-heading">Shade</td>
                        <td class="text-center font-weight-bold sticky-heading" :colspan="singleBom.orderDetails[0].orderPo[0].totalTexCount">Tex</td>
                        <td class="text-center font-weight-bold sticky-heading">Total Price</td>
                        <td class="text-center font-weight-bold sticky-heading">Total Value</td>
                    </tr>

                    <template v-for="(d, dIndx) in orderDeta.orderPo">
                            <template v-for="(s, sIndx) in d.shades">
                                <tr v-for="(m, mIndx) in texCountArray" :key="dIndx+'_'+sIndx+'_'+mIndx">
                                    <td v-if="sIndx == 0 && mIndx == 0" :rowspan="d.shades.length * 2"><span v-if="fields.buyer_id === '68'">{{ d.color_name }} | {{ d.remarks }} | {{ d.additional_color }}</span> <span v-else>{{ d.color_name }}</span></td>
                                    <td v-if="sIndx == 0 && mIndx == 0 && orderDeta.po_status === 'yes'" :rowspan="d.shades.length * 2" class="text-center">{{ d.qty }}</td>
                                    <td v-if="sIndx == 0 && mIndx == 0 && orderDeta.po_status === 'no'" :rowspan="d.shades.length * 2" class="text-center" :class="d.qty ? 'table-warning' : 'table-danger'">
                                        <input type="text" v-model="d.qty" class="form-control text-center bg-white" :id="`garment_qty_${dIndx}`" style="width:100px;" @input="threadGarmentQty(d,orderDeta)">
                                    </td>
                                    <td :class="s.shade_id ? 'table-warning' : 'table-danger'" v-if="mIndx == 0" :rowspan="texCountArray.length" style="position:relative;padding-left:25px;width:200px;">
                                        <a v-if="parseInt(sIndx) === 0" data-toggle="tooltip" data-placement="top" title="" data-original-title="Add More Shade" @click="addMoreShade(d)">
                                            <i class="fa fa-plus-circle text-success add-more-icon"></i>
                                        </a>
                                        <a v-if="parseInt(sIndx) !== 0" data-toggle="tooltip" data-placement="top" title="" data-original-title="Remove" @click="removeShade(d,sIndx)">
                                            <i class="fa fa-minus-circle text-danger add-more-icon"></i>
                                        </a>
                                        <v-select v-model="s.shade_id" :disabled="!d.qty" :options="shades" label="shade_name" :reduce="shade => shade.id" placeholder="Choose Shade..." :id="`item-thread-shade-${k}`" style="width:180px;background:white;">
                                
                                        </v-select> 
                                    </td>
                                    <template v-if="mIndx == 0">
                                        <template v-for="(t, tIndx) in s.tex" >
                                            <td :key="tIndx+'_'+mIndx+'_'+sIndx+'_'+dIndx" class="text-center tex-head">
                                            <a data-toggle="tooltip" data-placement="top" title="" :data-original-title="`Brand: ${t.brand ? t.brand : ''}, Length: ${t.length}, Consumption: ${t.unit_consumption ? t.unit_consumption : 0}, Price: ${t.price}, Total Value: ${t.total_value ? t.total_value : 0}`">{{ t.tex_name }}</a> 
                                            </td>
                                        </template>
                                    </template>
                                    <template v-if="mIndx == 1">
                                    
                                            <td v-for="(t, tIndx) in s.tex" :key="tIndx+'_'+mIndx+'_'+sIndx+'_'+dIndx" @click="showTexModal(s,d.color_name,sIndx,tIndx)" :class="texModal === d.color_name+'-'+sIndx+'-'+tIndx ? 'bg-yellow' : ''" class="text-center tooltip-wrapper" style="position:relative;cursor:pointer;">
                                                <div v-if="texModal === d.color_name+'-'+sIndx+'-'+tIndx" class="toolTip">
                                                    <div class="col-md-12 tex-modal">
                                                        
                                                        <div class="row p-2">
                                                            <div class="col-md-12 text-center p-2 mb-3" style="border-bottom:1px solid #eee;">
                                                                <b>Tex: {{ t.tex_name }}</b>
                                                            </div>
                                                            <div class="col-md-12 px-0">
                                                                <table class="table table-bordered">
                                                                    <tbody>
                                                                        <tr class="bg-primary">
                                                                            <td class="text-center" style="width:200px;">Brand</td>
                                                                            <td class="text-center">Length</td>
                                                                            <!-- <th class="text-center" style="width:150px;">Unit Consumption</th> -->
                                                                            <td class="text-center" style="width:170px;">Consumption (Meter)</td>
                                                                            <td class="text-center">Unit Price</td>
                                                                            <td class="text-center">Booking Price</td>
                                                                            <td class="text-center" style="width:115px;">Cone Quantity</td>
                                                                            <td class="text-center" style="width:100px;">Total Value</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="text-center" :class="t.brand ? 'table-warning' : 'table-danger'">
                                                                                <v-select v-model="t.brand" :options="threadBrands" placeholder="Choose Brand..." id="item-thread-brand" class="bg-white">
                            
                                                                                </v-select> 
                                                                            </td>
                                                                            <td class="text-center">{{ t.length }}</td>
                                                                            <!-- <td class="text-center">{{ parseFloat(singleBom.consumption) + parseFloat(singleBom.extra_qty) }}</td> -->
                                                                            <td class="text-center" :class="t.unit_consumption ? 'table-warning' : 'table-danger'">
                                                                                <input type="text" :id="`unit_consumption-${sIndx+tIndx}`" v-model="t.unit_consumption" @input="unitConsumption(t,d.qty)" class="form-control text-right bg-white">
                                                                            </td>
                                                                            <td class="text-right">{{ t.price }}</td>
                                                                            <td class="text-right">{{ t.booking_price }}</td>
                                                                            <td class="text-right">{{ t.req_qty }}</td>
                                                                            <td class="text-right">{{ t.total_value }}</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                            <div class="col-md-12">
                                                                <div class="form-group text-right">
                                                                    <button type="button" class="btn btn-sm btn-danger mr-3"  @click="closeTexModal(t,s,orderDeta)">Cancel</button>
                                                                    <button type="button" class="btn btn-sm btn-success"  @click="confirmTexData(t,s,d,orderDeta)">Confirm</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <a>{{ t.req_qty }}</a>
                                            </td>
                                    </template>
                                    <td v-if="mIndx == 0" :rowspan="texCountArray.length" class="text-right">
                                        {{ parseFloat(s.total_price).toFixed(4) }}
                                    </td>
                                    <td v-if="mIndx == 0" :rowspan="texCountArray.length" class="text-right">
                                        {{ parseFloat(s.total_value).toFixed(4) }}
                                    </td>
                                </tr>
                                
                            </template> 
                    </template>
                    <tr class="text-center active">
                        <td><b>Total</b></td>

                        <td class="text-center">
                            <a class="font-weight-bold" :class="parseFloat(garments_qty) > parseFloat(singleBom.garments_qty) ? 'text-danger' : 'text-dark'" data-toggle="tooltip" data-placement="top" title="" data-original-title="Booking Garments Quantity" > {{ parseFloat(garments_qty).toFixed(4) }}</a>
                        </td>
                        <td></td>
                        <td class="text-center" :colspan="orderDeta.orderPo[0].texCount.length">
                            <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Booking Cone Quantity" > {{ parseInt(orderDeta.orderBom.total_booking_qty) }}</a>
                        </td>
                        
                        <td class="text-right">
                            <a class="font-weight-bold" :class="parseFloat(orderDeta.orderBom.total_price) < parseFloat(orderDeta.orderBom.total_booking_price) ? 'text-danger' : ' text-dark'" data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Booking Price" > {{ parseFloat(orderDeta.orderBom.total_booking_price).toFixed(4) }}</a>
                        </td>
                        <td class="text-right">
                            <a class="font-weight-bold text-dark" data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Booking Value" > {{ parseFloat(orderDeta.orderBom.total_booking_value).toFixed(4) }}</a>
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
                    <input type="date" class="form-control" id="piDate" placeholder=" Shipment Date" v-model="singleBom.shipment_date" required>
                    <label for="piDate"> Shipment Date</label>
                </div>
            </div>
            <div class='col-xs-12 col-sm-2 pr0'>
                <div class="submit-invoice invoice-save-btn pull-right">
                    <button type="button" class="btn btn-outline-success" @click="submitForm()"> <i class="fa fa-save"></i> Update</button> 
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "ThreadComponentEdit",
    props:['singleBom','shades','threadBrands','fields'],
    data() {
        return {
            brand:'',
            texModal:'',
            texCountArray:[0,1],
            priceFlag:false,
            qtyFlag:false,
            garments_qty:0,
        }
    },
    created(){
        setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
        this.singleBom.shipment_date = this.fields.shipment_date;
        this.singleBom.description = this.fields.description;
        this.singleBom.remarks = this.fields.remarks;
        this.totalGarmentsQty();
        this.onLoadTotalCalculation();

    },
    mounted(){
        // console.log(this.singleBom.orderDetails[0].orderPo[0].totalTexCount);
    },
    methods: {
        submitForm()
        {
            if(this.qtyFlag)
            {
                 $.notify("Garment quantity must be numeric value and greater than 0!", 'error');
            }else if(this.priceFlag)
            {
                 $.notify("Order total booking price must be less than or equal to order total price!", 'error');
            }else{
                this.$emit('submitForm',this.singleBom);
            }
            
        },
        setTexBrand(orderDeta)
        {
            Object.values(orderDeta.orderPo).forEach((po) => {
                Object.values(po.shades).forEach((shade) => {
                    Object.values(shade.tex).forEach((tex) => {
                        tex.brand = this.brand;
                    });
                });
            });
        },
        addMoreShade(d)
        {

            Object.values(d.texCount).forEach((tex) => {
                tex.brand = this.brand;
            });
            const texCount = d.texCount;
            let tex = JSON.parse(JSON.stringify(texCount));

            d.shades.push({
                shade_id:'',
                tex: tex,
                total_price:0,
                total_value:0,
            });

            // console.log(d);

            setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
        },
        removeShade(d,index)
        {
            d.shades.splice(index, 1);
            this.onLoadTotalCalculation();
            setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
        },
        showTexModal(s,color_name,sIndx,tIndx)
        {
            this.texModal = '';
            if(s.shade_id)
            {
                this.texModal = color_name+'-'+sIndx+'-'+tIndx;
            }else{
                $.notify("Please select shade first!", 'error');
            }
        },
        totalGarmentsQty()
        {
            let total_garments_qty = 0;
            Object.values(this.singleBom.orderDetails[0].orderPo).forEach((po) => {
                if(parseFloat(po.qty) > 0)
                {
                    total_garments_qty += parseFloat(po.qty);
                }else{
                    total_garments_qty += 0;
                }
            });
            this.garments_qty = parseFloat(total_garments_qty).toFixed(4);
        },
        threadGarmentQty(d,orderDeta)
        {
            if(isNaN(d.qty) || parseFloat(d.qty) < 0)
            {
                d.qty = 0;
                $.notify("Garment quantity must be numeric value and greater than 0!", 'error');
                
            }else{
                let shade_booking_price = 0;
                let shade_total_value = 0;
                let total_order_price = orderDeta.orderBom.total_price;
                let total_booking_price = 0;
                let total_booking_qty = 0;
                let total_garments_qty = 0;
                Object.values(orderDeta.orderPo).forEach((po) => {
                    if(parseFloat(po.qty) > 0)
                    {
                        total_garments_qty += parseFloat(po.qty);
                    }else{
                        total_garments_qty += 0;
                    }
                });
                this.garments_qty = parseFloat(total_garments_qty).toFixed(4);
                orderDeta.orderBom.garments_qty = parseFloat(this.garments_qty).toFixed(4);
                this.qtyFlag = false;
                if(parseFloat(orderDeta.orderBom.garments_qty) > parseFloat(this.singleBom.garments_qty))
                {
                    // this.garments_qty -= parseFloat(d.qty).toFixed(4);
                    // orderDeta.orderBom.garments_qty = parseFloat(this.garments_qty).toFixed(4);
                    // d.qty = 0;
                    this.qtyFlag = true;
                    $.notify('Total booking garments quantity must be less than or equal to total order garments quantity!','error');
                }
                Object.values(d.shades).forEach((s) => {
                    Object.values(s.tex).forEach((t) => {
                        if(parseFloat(t.unit_consumption) > 0 && parseFloat(d.qty) > 0){
                            let len = parseInt(t.length);
                            t.req_qty = Math.round((d.qty * t.unit_consumption) / len);
                            t.booking_price = t.length > 0 ? ((t.unit_consumption * (t.price > 0 ? parseFloat(t.price) : 0))/parseInt(t.length)).toFixed(4) : 0;
                            t.total_value = ((t.req_qty > 0 ? parseFloat(t.req_qty) : 0) * (t.booking_price > 0 ? parseFloat(t.booking_price) : 0)).toFixed(4);
                            if(parseFloat(t.price) > 0)
                            {
                                shade_booking_price += parseFloat(t.booking_price);
                            }else{
                                shade_booking_price += 0;
                            }
                            if(parseFloat(t.total_value) > 0)
                            {
                                shade_total_value += parseFloat(t.total_value);
                            }else{
                                shade_total_value += 0;
                            }
                        }else{
                            shade_booking_price += 0;
                            shade_total_value += 0;
                        }
                    });
                    s.total_price = shade_booking_price ? parseFloat(shade_booking_price).toFixed(4) : 0;
                    s.total_value = shade_total_value ? parseFloat(shade_total_value).toFixed(4) : 0;
                });
                Object.values(orderDeta.orderPo).forEach((po) => {
                    Object.values(po.shades).forEach((shade) => {
                        Object.values(shade.tex).forEach((tex) => {
                            if(parseFloat(tex.unit_consumption) > 0 && parseFloat(po.qty) > 0){
                                if(parseFloat(tex.booking_price) > 0)
                                {
                                    total_booking_price += parseFloat(tex.booking_price);
                                }else{
                                    total_booking_price += 0;
                                }
                            }else{
                                total_booking_price += 0;
                                
                            }
                            if(parseFloat(tex.req_qty) > 0)
                            {
                                total_booking_qty += parseFloat(tex.req_qty);
                            }else{
                                total_booking_qty += 0;
                            }
                        });
                    });
                });

                orderDeta.orderBom.total_booking_price = parseFloat(total_booking_price).toFixed(4);
                orderDeta.orderBom.total_booking_qty = parseInt(Math.round(total_booking_qty));
                orderDeta.orderBom.total_booking_value = (parseFloat(orderDeta.orderBom.total_booking_price) * parseFloat(orderDeta.orderBom.total_booking_qty)).toFixed(4);
                if(parseFloat(total_booking_price) > parseFloat(total_order_price))
                {
                    this.priceFlag = true;
                    $.notify("Order total booking price must be less than or equal to order total price!", 'error');
                }else{
                    this.priceFlag = false;
                }
                
                
            }
        },
        unitConsumption(t,qty)
        {
            if(isNaN(t.unit_consumption) || parseFloat(t.unit_consumption) < 0)
            {
                t.unit_consumption = '';
                $.notify("Booking consumption must be numeric value and greater than 0!", 'error');
                
            }else{
                let len = parseInt(t.length);
                let cons = t.unit_consumption ? parseFloat(t.unit_consumption) : 0;
                t.req_qty = Math.round((qty * cons) / len);
                t.booking_price = t.length > 0 ? ((cons * (t.price > 0 ? parseFloat(t.price) : 0))/parseInt(t.length)).toFixed(4) : 0;
                t.total_value = ((t.req_qty > 0 ? parseFloat(t.req_qty) : 0) * (t.booking_price > 0 ? parseFloat(t.booking_price) : 0)).toFixed(4);
                // console.log(t);
            }
            
        },
        closeTexModal(t,s,orderDeta)
        {
            
            t.unit_consumption = '';
            t.req_qty = 0;
            t.total_value = 0;
            let shade_booking_price = 0;
            let shade_total_value = 0;
            let total_booking_price = 0;
            let total_item = 0;
            Object.values(s.tex).forEach((tex) => {
                if(parseFloat(tex.unit_consumption) > 0){
                    if(parseFloat(tex.price) > 0)
                    {
                        shade_booking_price += parseFloat(tex.booking_price);
                    }else{
                        shade_booking_price += 0;
                    }
                    if(parseFloat(tex.total_value) > 0)
                    {
                        shade_total_value += parseFloat(tex.total_value);
                    }else{
                        shade_total_value += 0;
                    }
                }
            });
            
            s.total_price = shade_booking_price ? parseFloat(shade_booking_price).toFixed(4) : 0;
            s.total_value = shade_total_value ? parseFloat(shade_total_value).toFixed(4) : 0;
            Object.values(orderDeta.orderPo).forEach((po) => {
                Object.values(po.shades).forEach((shade) => {
                    Object.values(shade.tex).forEach((tex) => {
                        if(parseFloat(tex.unit_consumption) > 0){
                            if(parseFloat(tex.booking_price) > 0)
                            {
                                total_booking_price += parseFloat(tex.booking_price);
                            }else{
                                total_booking_price += 0;
                            }
                        }
                    });
                });
            });
            orderDeta.orderBom.total_booking_price = parseFloat(total_booking_price).toFixed(4);
            setTimeout(() => {
                this.texModal = '';
            }, 200);

        },
        confirmTexData(t,s,d,orderDeta)
        {
            if(t.brand)
            {
                if(t.unit_consumption)
                {
                    let shade_booking_price = 0;
                    let shade_total_value = 0;
                    let shade_booking_qty = 0;
                    let total_order_price = orderDeta.orderBom.total_price;
                    let total_booking_price = 0;
                    let total_booking_qty = 0;
                    let total_item = 0;

                    //Shade
                    Object.values(s.tex).forEach((tex) => {
                        if(parseFloat(tex.unit_consumption) > 0){
                            if(parseFloat(tex.booking_price) > 0)
                            {
                                shade_booking_price += parseFloat(tex.booking_price);
                            }else{
                                shade_booking_price += 0;
                            }
                            if(parseFloat(tex.total_value) > 0)
                            {
                                shade_total_value += parseFloat(tex.total_value);
                            }else{
                                shade_total_value += 0;
                            }
                        }
                        if(parseFloat(tex.req_qty) > 0)
                        {
                            shade_booking_qty += parseFloat(tex.req_qty);
                        }else{
                            shade_booking_qty += 0;
                        }
                    });
                    
                    s.total_price = shade_booking_price ? parseFloat(shade_booking_price).toFixed(4) : 0;
                    s.total_value = shade_total_value ? parseFloat(shade_total_value).toFixed(4) : 0;
                    // s.total_booking_qty = shade_booking_qty ? shade_booking_qty : 0;
                    Object.values(orderDeta.orderPo).forEach((po) => {
                        Object.values(po.shades).forEach((shade) => {
                            Object.values(shade.tex).forEach((tex) => {
                                if(parseFloat(tex.unit_consumption) > 0){
                                    if(parseFloat(tex.booking_price) > 0)
                                    {
                                        total_booking_price += parseFloat(tex.booking_price);
                                    }else{
                                        total_booking_price += 0;
                                    }
                                }
                                if(parseFloat(tex.req_qty) > 0)
                                {
                                    total_booking_qty += parseFloat(tex.req_qty);
                                }else{
                                    total_booking_qty += 0;
                                }
                            });
                        });
                    });
                    // if(total_booking_price > 0 && total_item > 0)
                    // {
                        orderDeta.orderBom.total_booking_price = parseFloat(total_booking_price).toFixed(4);
                        orderDeta.orderBom.total_booking_qty = parseInt(Math.round(total_booking_qty));
                        orderDeta.orderBom.total_booking_value = (parseFloat(orderDeta.orderBom.total_booking_price) * parseFloat(orderDeta.orderBom.total_booking_qty)).toFixed(4);
                        if(parseFloat(total_booking_price) > parseFloat(total_order_price))
                        {
                            // total_booking_price = parseFloat(total_booking_price) - (t.booking_price ? parseFloat(t.booking_price) : 0);

                            // orderDeta.orderBom.total_booking_price = parseFloat(total_booking_price).toFixed(4);
                            // orderDeta.orderBom.total_booking_qty = parseInt(Math.round(parseFloat(total_booking_qty) - parseFloat(t.req_qty)));
                            // orderDeta.orderBom.total_booking_value = (parseFloat(orderDeta.orderBom.total_booking_price) * parseFloat(orderDeta.orderBom.total_booking_qty)).toFixed(4);
                            // t.unit_consumption = '';
                            // s.total_booking_qty -= t.req_qty ? t.req_qty : 0;
                            // s.total_price -= t.booking_price ? t.booking_price : 0;
                            // s.total_value -= t.total_value ? t.total_value : 0;
                            // t.booking_price = 0;
                            // t.req_qty = 0;
                            // t.total_value = 0;
                            this.priceFlag = true;
                            $.notify("Order total booking price must be less than or equal to order total price!", 'error');
                        }else{
                            this.priceFlag = false;
                            setTimeout(() => {
                                this.texModal = '';
                            }, 200);
                        }
                    // }
                }else{
                    $.notify("Please insert booking consumption!", 'error');
                }
            }else{
                $.notify("Please select brand!", 'error');
                
            }
            

        },

        onLoadTotalCalculation()
        {
            let total_booking_price = 0;
            let total_booking_qty = 0;
            let total_booking_value = 0;
            Object.values(this.singleBom.orderDetails[0].orderPo).forEach((po) => {
                Object.values(po.shades).forEach((shade) => {
                    Object.values(shade.tex).forEach((tex) => {
                        if(parseFloat(tex.unit_consumption) > 0){
                            if(parseFloat(tex.booking_price) > 0)
                            {
                                total_booking_price += parseFloat(tex.booking_price);
                            }else{
                                total_booking_price += 0;
                            }
                        }
                        if(parseFloat(tex.req_qty) > 0)
                        {
                            total_booking_qty += parseFloat(tex.req_qty);
                        }else{
                            total_booking_qty += 0;
                        }
                    });
                    if(parseFloat(shade.total_value) > 0)
                    {
                        total_booking_value += parseFloat(shade.total_value);
                    }else{
                        total_booking_value += 0;
                    }
                });
            });
            this.singleBom.orderDetails[0].orderBom.total_booking_price = parseFloat(total_booking_price).toFixed(4);
            this.singleBom.orderDetails[0].orderBom.total_booking_qty = parseInt(Math.round(total_booking_qty));
            // this.singleBom.orderDetails[0].orderBom.total_booking_value = parseFloat(total_booking_value);
            this.singleBom.orderDetails[0].orderBom.total_booking_value = (parseFloat(this.singleBom.orderDetails[0].orderBom.total_booking_price) * parseInt(this.singleBom.orderDetails[0].orderBom.total_booking_qty)).toFixed(4);
            if(parseFloat(total_booking_price) > parseFloat(total_order_price))
            {
                this.priceFlag = true;
                $.notify("Order total booking price must be less than or equal to order total price!", 'error');
            }else{
                this.priceFlag = false;
            }
        }

    }
}
</script>

<style scoped>
.add-more-icon{
    position: absolute;
    top: 35%;
    left: 3px;
    font-size: 20px;
}
.tex-head{
    background: #ceebee;
}
.toolTip{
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
    z-index:999;
    border: 1px solid #0badbf;
    opacity: 1;
    pointer-events: auto;
    -webkit-transform: translateY(0px);
    -moz-transform: translateY(0px);
    -ms-transform: translateY(0px);
    -o-transform: translateY(0px);
    transform: translateY(0px);
}

.toolTip .tex-modal{
  top: 100px;
  width: 900px;
    margin: 0 auto;
  background: white;
  border-radius: 5px;
}

.toolTip input{
    z-index:9999;
}

.bg-yellow{
    background-color:yellow;
}
</style>
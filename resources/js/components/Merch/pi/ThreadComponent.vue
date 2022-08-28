<template>
    <div class="col-md-12 px-0">
        <div class="panel panel-info border-panel">
            <div class="panel-body">
                <div class='row'>
                    <div class='col-xs-12 col-sm-3'>
                        <div class="form-group has-float-label has-required mb-0">
                            <input type="text" class="form-control" id="pi-no" placeholder="Enter PI Number..." v-model="singleBom.pi_no" required autocomplete="off">
                            <label for="pi-no">PI No.</label>
                        </div>
                    </div>
                    <div class='col-xs-12 col-sm-2'>
                        <div class="form-group has-float-label has-required mb-0">
                            <input type="date" class="form-control" id="piDate" placeholder="PI Date" v-model="singleBom.pi_date" required>
                            <label for="piDate">PI Date</label>
                        </div>
                    </div>
                    <div class='col-sm-2 pr0'>
                        <div class="form-group has-float-label has-required mb-0">
                            <v-select v-model="singleBom.pi_category" :options="pi_categories" placeholder="Choose PI Category..." id="pi-category">
                            </v-select>
                            <label for="pi-category">PI Category </label>
                        </div>
                    </div>
                    <div class='col-sm-2 pr0'>
                        <div class="form-group has-float-label has-required mb-0">
                            <v-select v-model="singleBom.ship_mode" :options="ship_mode" label="shipping_mode_name" :reduce="shipping_mode_name=>shipping_mode_name.id" placeholder="Choose shipping mode..." id="ship-mode">
                                <template slot="option.id" slot-scope="option">
                                <div style="display: flex; align-items: baseline">
                                    <p>{{ option.shipping_mode_name }}</p>
                                </div>
                                </template>
                            </v-select>
                            <label for="ship-mode">Ship Mode </label>
                        </div>
                    </div>
                    
                    <div class='col-xs-12 col-sm-3 pl-0'>
                        <div class="form-group has-float-label mb-0">
                            <input type="file" class="form-control" id="pi-file" placeholder="PI file" @change="fileChange">
                            <label for="pi-file">PI Upload</label>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
        <table class="table table-bordered table-fixed table-head table-quick" id="itemList">
            <tbody class="xyz-body" v-for="(orderDeta, k) in singleBom.orderDetails" style="position:relative;">
                <tr class="sticky-heading">
                    <td colspan="3">
                        <v-select v-model="brand" :options="threadBrands" @input="setTexBrand(orderDeta)" placeholder="Choose Brand..." id="item-thread-brand" style="width:250px;">
                        
                        </v-select> 
                    </td>
                    <td class="text-center" :colspan="orderDeta.orderPo[0].texCount.length">
                        <a class="font-weight-bold text-primary" style="float:left;" data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Cone Quantity" > {{ parseFloat(orderDeta.orderBom.total_booking_qty).toFixed(4) }}</a>
                        <a class="font-weight-bold text-primary" style="float:right;" data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Order Price" > {{ parseFloat(orderDeta.orderBom.total_price).toFixed(4) }}</a>
                    </td>
                    <td class="text-center">
                        <a class="font-weight-bold" :class="parseFloat(orderDeta.orderBom.total_price) < parseFloat(orderDeta.orderBom.total_booking_price) ? 'text-danger' : 'text-primary'" data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Booking Price" > {{ parseFloat(orderDeta.orderBom.total_booking_price).toFixed(4) }}</a>
                    </td>
                    <td class="text-center">
                        <a class="font-weight-bold" data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Booking Value" > {{ parseFloat(orderDeta.orderBom.total_booking_value).toFixed(4) }}</a>
                    </td>
                </tr>
                <tr class="sticky-heading bg-primary">
                    <td class="text-center font-weight-bold">Color</td>
                    <td class="text-center font-weight-bold">Garment Qty</td>
                    <td class="text-center font-weight-bold">Shade</td>
                    <td class="text-center font-weight-bold" :colspan="orderDeta.orderPo[0].texCount.length">Tex</td>
                    <td class="text-center font-weight-bold">Total Price</td>
                    <td class="text-center font-weight-bold">Total Value</td>
                </tr>

                <template v-for="(d, dIndx) in orderDeta.orderPo">
                        <template v-for="(s, sIndx) in d.shades">
                            <tr v-for="(m, mIndx) in texCountArray" :key="dIndx+'_'+sIndx+'_'+mIndx">
                                <td v-if="sIndx == 0 && mIndx == 0" :rowspan="d.shades.length * 2">{{ d.color_name }}</td>
                                <td v-if="sIndx == 0 && mIndx == 0" :rowspan="d.shades.length * 2" class="text-center">{{ d.qty }}</td>
                                <td v-if="mIndx == 0" :rowspan="texCountArray.length" style="position:relative;padding-left:25px;width:200px;">
                                    <a v-if="parseInt(sIndx) === 0" data-toggle="tooltip" data-placement="top" title="" data-original-title="Add More Shade" @click="addMoreShade(d)">
                                        <i class="fa fa-plus-circle text-success add-more-icon"></i>
                                    </a>
                                    <a v-if="parseInt(sIndx) !== 0" data-toggle="tooltip" data-placement="top" title="" data-original-title="Remove" @click="removeShade(d,sIndx)">
                                        <i class="fa fa-minus-circle text-danger add-more-icon"></i>
                                    </a>
                                    <v-select v-model="s.shade_id" :options="shades" label="shade_name" :reduce="shade => shade.id" placeholder="Choose Shade..." :id="`item-thread-shade-${k}`" style="width:180px;">
                            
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
                                   
                                        <td v-for="(t, tIndx) in s.tex" :key="tIndx+'_'+mIndx+'_'+sIndx+'_'+dIndx" @click="texModal = d.color_name+'-'+sIndx+'-'+tIndx" :class="texModal === d.color_name+'-'+sIndx+'-'+tIndx ? 'bg-yellow' : ''" class="text-center tooltip-wrapper" style="position:relative;cursor:pointer;">
                                            <div v-if="texModal === d.color_name+'-'+sIndx+'-'+tIndx" class="toolTip">
                                                <div class="col-md-12 tex-modal">
                                                    
                                                    <div class="row p-2">
                                                        <div class="col-md-12 text-center p-2 mb-3" style="border-bottom:1px solid #eee;">
                                                            <b>Tex: {{ t.tex_name }}</b>
                                                        </div>
                                                        <div class="col-md-12 px-0">
                                                            <table class="table table-bordered">
                                                                <thead class="bg-primary">
                                                                    <tr>
                                                                        <th class="text-center" style="width:200px;">Brand</th>
                                                                        <th class="text-center">Length</th>
                                                                        <th class="text-center" style="width:150px;">Unit Consumption</th>
                                                                        <th class="text-center" style="width:170px;">Booking Consumption</th>
                                                                        <th class="text-center">Price</th>
                                                                        <th class="text-center" style="width:115px;">Cone Quantity</th>
                                                                        <th class="text-center" style="width:100px;">Total Value</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr>
                                                                        <td class="text-center">
                                                                             <v-select v-model="t.brand" :options="threadBrands" placeholder="Choose Brand..." id="item-thread-brand">
                        
                                                                            </v-select> 
                                                                        </td>
                                                                        <td class="text-center">{{ t.length }}</td>
                                                                        <td class="text-center">{{ parseFloat(singleBom.consumption) + parseFloat(singleBom.extra_qty) }}</td>
                                                                        <td class="text-center">
                                                                            <input type="text" :id="`unit_consumption-${sIndx+tIndx}`" v-model="t.unit_consumption" @input="unitConsumption(t,d.qty)" class="form-control text-right">
                                                                        </td>
                                                                        <td class="text-right">{{ t.price }}</td>
                                                                        <td class="text-right">{{ t.req_qty }}</td>
                                                                        <td class="text-right">{{ t.total_value }}</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <!-- <div class="col-md-4">
                                                            <div class="form-group has-float-label">
                                                                 <v-select v-model="t.brand" :options="threadBrands" placeholder="Choose Brand..." id="item-thread-brand">
                        
                                                                </v-select> 
                                                                <label :for="`brand-${sIndx+tIndx}`">Brand</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" :id="`length-${sIndx+tIndx}`" v-model="t.length" class="form-control text-right" readonly>
                                                                <label :for="`length-${sIndx+tIndx}`">Length</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" :id="`unit_consumption-${sIndx+tIndx}`" :value="parseFloat(singleBom.consumption) + parseFloat(singleBom.extra_qty)"  class="form-control text-right" readonly>
                                                                <label :for="`unit_consumption-${sIndx+tIndx}`">Unit Consumption</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" :id="`unit_consumption-${sIndx+tIndx}`" v-model="t.unit_consumption" @input="unitConsumption(t,d.qty)" class="form-control text-right">
                                                                <label :for="`unit_consumption-${sIndx+tIndx}`">Booking Consumption</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" :id="`price-${sIndx+tIndx}`" v-model="t.price" class="form-control text-right" readonly>
                                                                <label :for="`price-${sIndx+tIndx}`">Price</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" :id="`req_qty-${sIndx+tIndx}`" v-model="t.req_qty" class="form-control text-right" readonly>
                                                                <label :for="`req_qty-${sIndx+tIndx}`">Cone Quantity</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" :id="`total_value-${sIndx+tIndx}`" v-model="t.total_value" class="form-control text-right" readonly>
                                                                <label :for="`total_value-${sIndx+tIndx}`">Total Value</label>
                                                            </div>
                                                        </div> -->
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
               
            </tbody>
        </table>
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

            <div class='col-xs-12 col-sm-4 pr0'>
                
                <div class="submit-invoice invoice-save-btn pull-right">
                    <button type="button" class="btn btn-outline-success" @click="submitForm()"> <i class="fa fa-save"></i> Save</button> 
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "ThreadComponent",
    props:['singleBom','shades','threadBrands','fields','ship_mode'],
    data() {
        return {
            brand:'',
            texModal:'',
            texCountArray:[0,1],
            pi_categories: ['Foreign', 'Local'],
            attachments:''
        }
    },
    created(){
        setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
        this.singleBom.pi_date = this.fields.pi_date;
        this.singleBom.pi_category = this.fields.pi_category;
        this.singleBom.ship_mode = this.fields.ship_mode;
        this.singleBom.description = this.fields.description;
    },
    methods: {
        fileChange(e){
            this.attachments = e.target.files[0];
        },
        submitForm()
        {
            this.$emit('submitForm',this.singleBom);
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
            setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
        },
        unitConsumption(t,qty)
        {
            if(isNaN(t.unit_consumption) && parseFloat(t.unit_consumption) < 0)
            {
                t.unit_consumption = '';
                $.notify("Booking consumption must be numeric value and greater than 0!", 'error');
                
            }else if(parseFloat(t.unit_consumption) > (parseFloat(this.singleBom.consumption) + parseFloat(this.singleBom.extra_qty)))
            {
                t.unit_consumption = '';
                $.notify("Booking consumption must be less than or equal unit consumption!", 'error');
                
            }else{
                let len = parseInt(t.length);
                let cons = t.unit_consumption ? parseFloat(t.unit_consumption) : 0;
                t.req_qty = Math.ceil((qty * cons) / len);
                t.total_value = (t.req_qty > 0 ? parseFloat(t.req_qty) : 0) * (t.price > 0 ? parseFloat(t.price) : 0);
            }
            
        },
        closeTexModal(t,s,orderDeta)
        {
            
            t.brand = '';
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
                        shade_booking_price += parseFloat(tex.price);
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
            
            s.total_price = shade_booking_price ? shade_booking_price : 0;
            s.total_value = shade_total_value ? shade_total_value : 0;
            Object.values(orderDeta.orderPo).forEach((po) => {
                Object.values(po.shades).forEach((shade) => {
                    Object.values(shade.tex).forEach((tex) => {
                        if(parseFloat(tex.unit_consumption) > 0){
                            if(parseFloat(tex.price) > 0)
                            {
                                total_booking_price += parseFloat(tex.unit_consumption) * parseFloat(tex.price);
                                total_item++;
                            }else{
                                total_booking_price += 0;
                            }
                        }
                    });
                });
            });
            orderDeta.orderBom.total_booking_price = total_item > 0 ? parseFloat(total_booking_price/total_item).toFixed(4) : 0;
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
                            if(parseFloat(tex.price) > 0)
                            {
                                shade_booking_price += parseFloat(tex.price);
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
                    
                    s.total_price = shade_booking_price ? shade_booking_price : 0;
                    s.total_value = shade_total_value ? shade_total_value : 0;
                    // s.total_booking_qty = shade_booking_qty ? shade_booking_qty : 0;
                    Object.values(orderDeta.orderPo).forEach((po) => {
                        Object.values(po.shades).forEach((shade) => {
                            Object.values(shade.tex).forEach((tex) => {
                                if(parseFloat(tex.unit_consumption) > 0){
                                    if(parseFloat(tex.price) > 0)
                                    {
                                        total_booking_price += parseFloat(tex.unit_consumption) * parseFloat(tex.price);
                                        total_item++;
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
                    if(total_booking_price > 0 && total_item > 0)
                    {
                        orderDeta.orderBom.total_booking_price = parseFloat(total_booking_price/total_item).toFixed(4);
                        orderDeta.orderBom.total_booking_qty = parseFloat(total_booking_qty).toFixed(4);
                        orderDeta.orderBom.total_booking_value = (parseFloat(orderDeta.orderBom.total_booking_price) * parseFloat(orderDeta.orderBom.total_booking_qty)).toFixed(4);
                        if(parseFloat(total_booking_price/total_item) > parseFloat(total_order_price))
                        {
                            total_booking_price = parseFloat(total_booking_price) - ((t.unit_consumption ? parseFloat(t.unit_consumption) : 0) * parseFloat(t.price));
                            total_item -= 1;
                            orderDeta.orderBom.total_booking_price = parseFloat(total_booking_price/total_item).toFixed(4);
                            orderDeta.orderBom.total_booking_qty = (parseFloat(total_booking_qty) - parseFloat(t.req_qty)).toFixed(4);
                            orderDeta.orderBom.total_booking_value = (parseFloat(orderDeta.orderBom.total_booking_price) * parseFloat(orderDeta.orderBom.total_booking_qty)).toFixed(4);
                            t.unit_consumption = '';
                            s.total_booking_qty -= t.req_qty ? t.req_qty : 0;
                            t.req_qty = 0;
                            t.total_value = 0;
                            s.total_price -= t.price ? t.price : 0;
                            s.total_value -= t.total_value ? t.total_value : 0;
                           
                            $.notify("Order total booking price must be less than or equal to order total price!", 'error');
                        }else{
                            setTimeout(() => {
                                this.texModal = '';
                            }, 200);
                        }
                    }
                }else{
                    $.notify("Please insert booking consumption!", 'error');
                }
            }else{
                $.notify("Please select brand!", 'error');
                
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
  top: 60px;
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
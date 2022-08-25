<template>
    <div class="col-md-12 px-0">
        <table class="table table-bordered table-fixed table-head table-quick" id="itemList">
            <!-- <thead>
                <tr class="text-center active">
                    <th class="vertical-align" width="15%">Tex Name</th>
                    <th class="vertical-align" width="10%">Tex <br>Length</th>
                    <th class="vertical-align" width="10%">Unit <br>Consumption</th>
                    <th class="vertical-align" width="10%">Booking <br>Consumption</th>
                    <th class="vertical-align" width="5%">Unit Price</th>
                    <th class="vertical-align" width="10%">Booking Price</th>
                    <th class="vertical-align" width="5%">UOM</th>
                    <th class="vertical-align" width="10%">Cone Qty</th>
                    <th width="10%" class="vertical-align">Booking Qty</th>
                    <th width="10%" class="vertical-align">Total Value</th> 
                </tr>
                
            </thead> -->
            <tbody class="xyz-body" v-for="(orderDeta, k) in singleBom.orderDetails" style="position:relative;">
                <tr class="sticky-heading">
                    <td :colspan="orderDeta.orderPo[0].texCount.length+3">
                        <v-select v-model="brand" :options="threadBrands" @input="setTexBrand(orderDeta)" placeholder="Choose Brand..." id="item-thread-brand" style="width:250px;">
                        
                        </v-select> 
                    </td>
                    <td class="text-center">
                        <a class="font-weight-bold text-primary" data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Order Price" > {{ parseFloat(orderDeta.orderBom.total_price).toFixed(4) }}</a>
                    </td>
                    <td class="text-center">
                        <a class="font-weight-bold" :class="parseFloat(orderDeta.orderBom.total_price) < parseFloat(orderDeta.orderBom.total_booking_price) ? 'text-danger' : 'text-primary'" data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Booking Price" > {{ parseFloat(orderDeta.orderBom.total_booking_price).toFixed(4) }}</a>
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
                            <tr v-for="(m, mIndx) in texCount" :key="dIndx+sIndx+mIndx">
                                <td v-if="sIndx == 0 && mIndx == 0" :rowspan="d.shades.length * 2">{{ d.color_name }}</td>
                                <td v-if="sIndx == 0 && mIndx == 0" :rowspan="d.shades.length * 2" class="text-center">{{ d.qty }}</td>
                                <td v-if="mIndx == 0" :rowspan="texCount.length" style="position:relative;padding-left:25px;width:200px;">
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
                                        <td :key="tIndx" class="text-center tex-head">
                                           <a data-toggle="tooltip" data-placement="top" title="" :data-original-title="`Brand: ${t.brand ? t.brand : ''}, Length: ${t.length}, Consumption: ${t.unit_consumption ? t.unit_consumption : 0}, Price: ${t.price}, Total Value: ${t.total_value ? t.total_value : 0}`">{{ t.tex_name }}</a> 
                                        </td>
                                    </template>
                                </template>
                                <template v-if="mIndx == 1">
                                    <template v-for="(t, tIndx) in s.tex" >
                                        <td :key="tIndx" @click="texModal = d.color_name+'-'+sIndx+'-'+tIndx" :class="texModal === d.color_name+'-'+sIndx+'-'+tIndx ? 'bg-yellow' : ''" class="text-center tooltip-wrapper" style="position:relative;cursor:pointer;">
                                            <div v-if="texModal === d.color_name+'-'+sIndx+'-'+tIndx" class="toolTip">
                                                <div class="col-md-12 tex-modal">
                                                    
                                                    <div class="row p-2">
                                                        <div class="col-md-12 text-center p-2 mb-3" style="border-bottom:1px solid #eee;">
                                                            <b>Tex: {{ t.tex_name }}</b>
                                                        </div>
                                                        <div class="col-md-4">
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
                                                                <input type="text" :id="`unit_consumption-${sIndx+tIndx}`" :value="parseFloat(singleBom.consumption) + parseFloat(singleBom.extra_qty)" @input="unitConsumption(t,s,d,orderDeta)" class="form-control text-right" readonly>
                                                                <label :for="`unit_consumption-${sIndx+tIndx}`">Unit Consumption</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" :id="`unit_consumption-${sIndx+tIndx}`" v-model="t.unit_consumption" @input="unitConsumption(t,d)" class="form-control text-right">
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
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group text-right">
                                                                <button type="button" class="btn btn-sm btn-danger mr-3"  @click="closeTexModal(t)">Close</button>
                                                                <button type="button" class="btn btn-sm btn-success"  @click="confirmTexData(t,s,d,orderDeta)">OK</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <a>{{ t.req_qty }}</a>
                                        </td>
                                    </template>
                                </template>
                                <td v-if="mIndx == 0" :rowspan="texCount.length" class="text-right">
                                    {{ s.total_price }}
                                </td>
                                <td v-if="mIndx == 0" :rowspan="texCount.length" class="text-right">
                                    {{ s.total_value }}
                                </td>
                            </tr>
                            
                        </template> 
                </template>
               
            </tbody>
        </table>
        <div class='row'>
            <div class='col-xs-12 col-sm-8 pr0'>
                <div class="form-group has-float-label mb-0">
                    <textarea v-model="singleBom.remarks" id="remarks" class="form-control" rows="2"></textarea>
                    <label for="remarks">Remarks</label>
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
                    <button type="button" class="btn btn-outline-success" @click="formSubmit()"> <i class="fa fa-save"></i> Save</button> 
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "ThreadComponent",
    props:['singleBom','shades','threadBrands'],
    data() {
        return {
            brand:'',
            texModal:'',
            texCount:[0,1],
        }
    },
    created(){
            setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
        },
    methods: {
        formSubmit()
        {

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
            const shade = {
                shade_id:'',
                tex: d.texCount,
                total_price:0,
                total_value:0,
            }
            d.shades.push(shade);
        },
        removeShade(d,index)
        {
            d.shades.splice(index, 1);
        },
        unitConsumption(t,d)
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
                t.req_qty = Math.ceil((d.qty * cons) / len);
                t.total_value = (t.req_qty > 0 ? parseFloat(t.req_qty) : 0) * (t.price > 0 ? parseFloat(t.price) : 0);
            }
            
        },
        closeTexModal(t)
        {
            
            t.brand = '';
            t.unit_consumption = '';
            t.req_qty = 0;
            t.total_value = '';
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

                    let total_booking_price = 0;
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
                    });
                    console.log(shade_booking_price,shade_total_value);
                    // s.total_price = shade_booking_price ? shade_booking_price : 0;
                    // s.total_value = shade_total_value ? shade_total_value : 0;
                    // Object.values(orderDeta.orderPo).forEach((po) => {
                    //     Object.values(po.shades).forEach((shade) => {
                    //         Object.values(shade.tex).forEach((tex) => {
                    //             if(parseFloat(tex.price) > 0)
                    //             {
                    //                 total_booking_price += (tex.booking_consumption ? parseFloat(tex.booking_consumption) : 0) * parseFloat(tex.price);
                    //                 total_item++;
                    //             }else{
                    //                 total_booking_price += 0;
                    //             }
                    //         });
                    //     });
                    // });
                    // if(total_booking_price > 0 && total_item > 0)
                    // {
                    //     orderDeta.orderBom.total_booking_price = parseFloat(total_booking_price/total_item).toFixed(4);
                    //     if(parseFloat(total_booking_price/total_item) > parseFloat(total_order_price))
                    //     {
                    //         total_booking_price = parseFloat(total_booking_price) - ((t.booking_consumption ? parseFloat(t.booking_consumption) : 0) * parseFloat(t.price));
                    //         total_item -= 1;
                    //         orderDeta.orderBom.total_booking_price = parseFloat(total_booking_price/total_item).toFixed(4);
                    //         t.booking_consumption = '';
                    //         t.req_qty = 0;
                    //         t.total_value = '';
                    //         s.total_price -= t.price ? t.price : 0;
                    //         s.total_value -= t.total_value ? t.total_value : 0;
                    //         $.notify("Order total booking price must be less than or equal to order total price!", 'error');
                    //     }else{
                    //         setTimeout(() => {
                    //             this.texModal = '';
                    //         }, 200);
                    //     }
                    // }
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
      position: absolute;
  top: 15%;
  width: 750px;
  left: 33%;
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
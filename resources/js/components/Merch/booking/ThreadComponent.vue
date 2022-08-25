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
            <tbody class="xyz-body" v-for="(orderDeta, k) in singleBom.orderDetails">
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
                                           <a data-toggle="tooltip" data-placement="top" title="" :data-original-title="`Brand: ${t.brand ? t.brand : ''} | Length: ${t.length} | Consumption: ${t.unit_consumption ? t.unit_consumption : 0} | Price: ${t.price} | Total Value: ${t.total_value ? t.total_value : 0}`">{{ t.tex_name }}</a> 
                                        </td>
                                    </template>
                                </template>
                                <template v-if="mIndx == 1">
                                    <template v-for="(t, tIndx) in s.tex" >
                                        <td :key="tIndx" class="text-center">{{ t.req_qty }}</td>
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
    </div>
</template>

<script>
export default {
    name: "ThreadComponent",
    props:['singleBom','shades','threadBrands'],
    data() {
        return {
            brand:'',
            texCount:[0,1]
        }
    },
    created(){
            setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
        },
    methods: {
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
</style>
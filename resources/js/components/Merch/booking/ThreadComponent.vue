<template>
    <div class="col-md-12">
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
                <!-- <tr class="sticky-heading">
                    <td colspan="6">
                        <v-select v-model="brand" :options="threadBrands" @input="setTexBrand" placeholder="Choose..." id="item-thread-brand">
                        
                        </v-select> 
                    </td>
                    <td colspan="6" class="text-right">
                    <b style="float:left;">Total Order Price: {{ parseFloat(orderDeta.orderBom.total_price).toFixed(4) }}</b>
                    <b style="float:right;">Total Booking Price: {{ parseFloat(orderDeta.orderBom.total_booking_price).toFixed(4) }}</b>
                    </td>
                </tr> -->
                <template v-for="(d,ck) in orderDeta.orderPo">
                    <tr class="active" :key="ck+d.color_name">
                        <td rowspan="2">{{ d.color_name }}</td>
                        <td rowspan="2">{{ d.qty }}</td>
                        <td rowspan="2">
                            <v-select v-model="d.shade_id" :options="shades" label="shade_name" :reduce="shade => shade.id" placeholder="Choose Shade..." :id="`item-thread-shade-${k}`">
                            
                            </v-select> 
                        </td>
                        <template v-for="(tex, k) in d.texCount">
                            <td :key="k">{{ tex.tex_name }}</td>
                        </template>
                        <td rowspan="2"></td>
                    </tr>
                    <tr>
                        <td  v-for="(tex, k) in d.texCount" :key="k+ck+d.color_name"> {{ tex.req_qty }}</td>
                    </tr>
                    <!-- <tr :key="ck+d.color_name">
                        <td rowspan="2">A</td>
                        <td rowspan="2">B</td>
                        <td rowspan="2">C</td>
                        <td>T1</td>
                        <td>T2</td>
                        <td>T3</td>
                        <td rowspan="2">D</td>
                    </tr>
                    <tr  v-for="(tex, k) in d.texCount" :key="k+ck+d.color_name+2">
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                    </tr> -->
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
        }
    }
}
</script>

<style scoped>

</style>
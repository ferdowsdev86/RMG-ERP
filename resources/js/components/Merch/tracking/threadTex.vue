<template>
	<tr>
        <td> {{ texCo.tex_name }} </td>
        <td> {{ texCo.length }} </td>
        <td> 
            <v-select v-model="texCo.thread_brand" :options="getThreadBrand" placeholder="Choose..." id="item-thread-brand">
            </v-select> </td>
        <td> 
            <input type="number" step="any" class="form-control cursor-pointer" v-model="texCo.unit_consumption" @input="thradUnitConsumption()">
        </td>
        <td>{{ uom }}</td>
        
        <td > {{ texCo.req_qty }} </td>
        <td> 
            <input type="number" step="any" class="form-control cursor-pointer" v-model="texCo.booking_qty">
        </td>
    </tr>
</template>
<script>
    
    export default {
        name: "Booking-Create-table",
        data() {
            return {
                url: window.location.origin,
                getThreadBrand: ['Astra', 'Dual Duty', 'Epic', 'PPC'],
                texCo: {}
            }
        },
        props:['color', 'texd', 'uom'],
        created() {
        	this.texCo = JSON.parse(JSON.stringify(this.texd));
        },
        methods:{
            thradUnitConsumption(){
                let tex1 = this.texCo;
                let len = parseInt(tex1.length);
                let cons = parseFloat(tex1.unit_consumption);
                let gQty = this.color.qty;
                console.log(len, cons, gQty)
                this.texCo.req_qty = Math.ceil((gQty * cons) / len);
                this.texCo.booking_qty = this.texCo.req_qty;
            },
            
        },
        
    }
</script>
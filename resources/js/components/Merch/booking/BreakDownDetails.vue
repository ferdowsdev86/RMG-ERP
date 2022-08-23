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
        name: "BreakDownDetails",
        data() {
            return {
                url: window.location.origin,
            }
        },
        props:['color', 'texd', 'uom'],
        
        methods:{
            
            
        },
        
    }
</script>
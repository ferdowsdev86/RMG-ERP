<template>
    <div class="load-costing">
        <div class="page-content content-show table-section-content">
            <div class="panel panel-info border-panel">
                <div class="panel-heading">Order Booking For - <b>{{ summary.supplier_name }}</b></div>
                <div class="panel-body">
                    <div class="item_section fixed_making border-1">
                        <div v-for="(details, f) in getdata" :key="f">
                            <table class="table table-bordered table-hover table-fixed table-head table-quick" id="itemList">
                                <thead>
                                    <tr class="text-center active">
                                        <!-- <th class="vertical-align">Article</th> -->
                                        <th class="vertical-align" width="100">Unit Consumption</th>
                                        <th class="vertical-align">Unit Price</th>
                                        <th class="vertical-align">UOM</th>
                                        <th class="vertical-align">Garments Qty</th>
                                        <th class="vertical-align" width="100">Booking Consumption</th>
                                        <th class="vertical-align" width="100">Booking Price</th>
                                        <th class="vertical-align" width="80">Price Variation</th>
                                        <th class="vertical-align">Required Qty</th>
                                        <th class="vertical-align" width="120">Booking Qty</th>
                                        <th class="vertical-align">Total Value</th>
                                        <th class="vertical-align">Booking Value</th>
                                    </tr>
                                </thead>
                                <tbody class="xyz-body" v-for="orderDeta in details.orderDetails">
                                    <!-- <template v-if="orderDeta.orderBom.depends_on === '0' || orderDeta.orderBom.depends_on === ''">      
                                        <tr>
                                            <td>{{k+1}}</td>
                                            
                                            <td>
                                                {{ orderDeta.orderBom.item_description }}
                                                <br>
                                                {{ orderDeta.orderBom.composition }}, {{ orderDeta.orderBom.construction }}
                                            </td>
                                            <td> {{ orderDeta.orderBom.unit_consumption }}</td>
                                            <td>{{ orderDeta.orderBom.uom }}</td>

                                            <td> - </td>
                                            <td> - </td>
                                            <td> {{ orderDeta.orderBom.garments_qty }}  </td>
                                            <td> {{ orderDeta.orderBom.precost_req_qty }}  </td>
                                            <td> 
                                                <input type="number" step="any" class="form-control cursor-pointer" v-model="orderDeta.orderBom.booking_qty">
                                            </td>
                                            <td v-if="singleBom.item_name === 'Zipper'">
                                                <input type="text" step="any" class="form-control cursor-pointer" @input="singleDetailChange()">
                                            </td>
                                        </tr>
                                    </template> -->
                                    <template v-if="orderDeta.orderBom.depends_on === '1'" v-for="(item,k) in orderDeta.orderPo">
                                        <tr v-if="orderDeta.orderBom.depends_on === '1'">
                                            <td colspan="13">
                                                <h4 class="capilize">{{ item.color_name }}</h4> 
                                            </td>
                                        </tr>
                                        <tr>
                                            <td> {{ orderDeta.orderBom.unit_consumption }}</td>
                                            <td> {{ orderDeta.orderBom.precost_unit_price }}</td>
                                            <td>{{ orderDeta.orderBom.uom }}</td>
                                            <td> {{ orderDeta.orderBom.garments_qty }}</td>
                                    
                                            <td class="table-warning"> 
                                                <input type="number" step="any" v-model="item.booking_consumption" class="form-control cursor-pointer" @input="changeConsumption(item)">
                                            </td>
                                            
                                            <!-- <td class="table-warning"> 
                                                <input type="number" step="any" v-model="item.booking_unit_price" class="form-control cursor-pointer" @input="changePrice(item)">
                                            </td>
                                            <td>
                                                {{ item.variation_unit_price }}
                                            </td>
                                            <td> <a >{{ item.precost_req_qty }}</a></td>
                                            <td class="table-warning"> 
                                                <input type="number" step="any" v-model="item.booking_qty" class="form-control cursor-pointer" @input="changeQty(item)">
                                            </td>
                                            <td> {{ item.total_value }}</td>
                                            <td> {{ item.booking_value }}</td> -->



                                            <!-- <td> {{ data.color_name }} </td>
                                            <td> - </td>
                                            <td> {{ data.qty }} </td>
                                            <td> {{ data.req_qty }} </td>
                                            <td> 
                                                <input type="number" step="any" class="form-control cursor-pointer" v-model="data.booking_qty">
                                            </td> -->
                                            
                                        </tr>
                                    </template>
                                    
                                </tbody>
                            </table>
                        </div>
                        
                    </div>  
                    <div class="panel panel-info border-panel">
                        <div class="panel-body">
                            <div class='row'>
                                <div class='col-xs-12 col-sm-4 pr0'>
                                    <div class="form-group has-float-label mb-0">
                                        <textarea v-model="fields.remarks" id="remarks" class="form-control" rows="2"></textarea>
                                        <label for="remarks">Remarks</label>
                                    </div>
                                </div> 
                                <div class='col-xs-12 col-sm-4 pr0'>
                                    <div class="form-group has-float-label mb-0">
                                        <textarea v-model="summary.description" id="description" class="form-control" rows="2"></textarea>
                                        <label for="description">Description</label>
                                    </div>
                                </div> 
                                <div class='col-xs-12 col-sm-2'>
                                    <div class="form-group has-float-label has-required mb-0">
                                        <input type="date" class="form-control" id="piDate" placeholder=" Ex-Mil Date" v-model="fields.shipment_date" required>
                                        <label for="piDate"> Ex-Mil Date</label>
                                    </div>
                                </div>
                                <div class='col-xs-12 col-sm-2 pr0'>
                                    
                                    <div class="submit-invoice invoice-save-btn pull-right">
                                        <button type="button" class="btn btn-outline-success" @click="formSubmit()"> <i class="fa fa-save"></i> Save</button> 
                                    </div>
                                </div>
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
        name: "BookingDetails",
        data() {
            return {
                url: window.location.origin,
            }
        },
        props:['getdata', 'summary', 'fields'],
        created(){
            setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
        },
        methods:{
            changeConsumption(item){
                if(parseFloat(item.booking_consumption) > parseFloat(item.unit_consumption)){
                    $.notify("The booking consumption can't exceed the unit consumption!", 'error');
                    item.booking_consumption = item.unit_consumption;
                }
                item.booking_max_qty = parseFloat(item.booking_consumption*item.garments_qty).toFixed(4);
                item.booking_qty = item.booking_max_qty;
                this.changeSummary(item);
            },
            changePrice(item){
                if(parseFloat(item.booking_unit_price) > parseFloat(item.precost_unit_price)){
                    $.notify("The booking price can't exceed the unit price!", 'error');
                    item.booking_unit_price = item.precost_unit_price;
                }

                item.total_booking_price = parseFloat(item.booking_consumption*item.booking_unit_price).toFixed(4);
                item.variation_unit_price = parseFloat(item.precost_unit_price - item.booking_unit_price).toFixed(4);
                item.variation_total_price = parseFloat(item.total_price - item.total_booking_price).toFixed(4);
                this.changeSummary(item);
            },
            changeQty(item){
                if(parseFloat(item.booking_qty) > parseFloat(item.booking_max_qty)){
                    $.notify("The booking qty can't exceed the booking required qty!", 'error');
                    item.booking_qty = item.booking_max_qty;
                }
                this.changeSummary(item);
            },
            changeSummary(item){
                item.booking_value = parseFloat(item.total_booking_price * item.booking_qty).toFixed(4)
            },
            formSubmit(){
                $('.app-loader').show();
                this.fields.data = this.getdata;
                this.fields.summary = this.summary;
                axios.post(this.url+'/merch/order-greige-booking', this.fields)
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
            },
        },
        
    }
</script>
<style scoped>
    .form-control { line-height: 20px;}
    .fixed_making{
        height: calc(45vh);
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
</style>
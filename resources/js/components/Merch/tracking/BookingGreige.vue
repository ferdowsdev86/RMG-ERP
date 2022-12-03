<template>
    <div class="load-costing">
        <div class="page-content content-show table-section-content">
            <div class="panel panel-info border-panel">
                <div class="panel-heading">Order Booking For - <b>{{ summary.supplier_name }}</b></div>
                <div class="panel-body">
                    <div class="item_section fixed_making border-1">
                        <table class="table table-bordered table-hover table-fixed table-head table-quick" id="itemList">
                            <thead>
                                <tr class="text-center active">
                                    <!-- <th class="vertical-align">Item </th> -->
                                    <!-- <th class="vertical-align">Item Description </th> -->
                                    <th class="vertical-align">Article</th>
                                    <th class="vertical-align">Color</th>
                                    <!-- <th class="vertical-align" width="100">Unit Consumption</th> -->
                                    <!-- <th class="vertical-align">Unit Price</th> -->
                                    <th class="vertical-align" width="80">UOM</th>
                                    <th class="vertical-align" width="120">Garments Qty</th>
                                    <th class="vertical-align" width="150">Unit Consumption</th>
                                    <th class="vertical-align" width="100">Unit Price</th>
                                    <th class="vertical-align" width="120">Total Price</th>
                                    <th class="vertical-align" width="120">Total Variation</th>
                                    <th class="vertical-align" width="120">Required Qty</th>
                                    <th class="vertical-align" width="120">Booking Qty</th>
                                    <!-- <th class="vertical-align">Total Value</th> -->
                                    <th class="vertical-align" width="120">Required Value</th>
                                </tr>
                            </thead>
                            <tbody class="xyz-body" v-for="(item, f) in getdata" :key="f">
                                <tr>
                                    <td colspan="4"> <h4 class="capilize">{{ item.item_name }}</h4> </td>
                                    <td> 
                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Unit Consumption"  class="number fwb">{{ item.unit_consumption }}</a>
                                    </td>
                                    <td> 
                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Unit Price"  class="number fwb">{{ item.precost_unit_price }}</a>
                                    </td>
                                    <td> 
                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Price"  class="number fwb">{{ item.total_price }}</a>
                                    </td>
                                    <!-- <td> 
                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Booking Price"  class="number fwb">{{ item.total_booking_price }}</a>
                                    </td> -->
                                    <td> 
                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Variation Price"  class="number fwb">{{ item.variation_total_price }}</a>
                                    </td>
                                    <td></td>
                                    <td> 
                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Required Qty"  class="number fwb">{{ item.precost_req_qty }}</a>
                                    </td>
                                    <td> 
                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Required Value"  class="number fwb">{{ item.total_value }}</a>
                                    </td>
                                </tr>
                                <tr class="">
                                    
                                    <td> {{ item.article_name }}</td>
                                    <td> {{ item.color_name }}</td>
                                    <!-- <td> {{ item.unit_consumption }}</td> -->
                                    <!-- <td> {{ item.precost_unit_price }}</td> -->
                                    <td> {{ item.uom }}</td>
                                    
                                    <td> {{ item.garments_qty }}</td>
                                    
                                    <td class="table-warning"> 
                                        <input type="number" step="any" v-model="item.booking_consumption" class="form-control cursor-pointer" @input="changeConsumption(item)">
                                    </td>
                                    
                                    <td class="table-warning"> 
                                        <input type="number" step="any" v-model="item.booking_unit_price" class="form-control cursor-pointer" @input="changePrice(item)">
                                    </td>
                                    <td>
                                        {{ item.total_booking_price }}
                                    </td>
                                    <td>
                                        {{ item.variation_unit_price }}
                                    </td>
                                    <td> <a >{{ item.booking_max_qty }}</a></td>
                                    <td class="table-warning"> 
                                        <input type="number" step="any" v-model="item.booking_qty" class="form-control cursor-pointer" @input="changeQty(item)">
                                    </td>
                                    <td> {{ item.booking_value }}</td>
                                    
                                </tr>
                                <tr v-if="getdata.length === 0" >
                                    <td colspan="11"> <h4 class="text-center"> No item found! </h4></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>  
                    <div class="panel panel-info border-panel">
                        <div class="panel-body">
                            <div class='row'>
                                <div class='col-xs-12 col-sm-3 pr0'>
                                    <div class="form-group has-float-label mb-0">
                                        <textarea v-model="fields.remarks" id="remarks" class="form-control" rows="2"></textarea>
                                        <label for="remarks">Remarks</label>
                                    </div>
                                </div> 
                                <div class='col-xs-12 col-sm-3 pr0'>
                                    <div class="form-group has-float-label mb-0">
                                        <textarea v-model="fields.description" id="description" class="form-control" rows="2"></textarea>
                                        <label for="description">Description</label>
                                    </div>
                                </div> 
                                <div class='col-xs-12 col-sm-2'>
                                    <div class="form-group has-float-label has-required mb-0">
                                        <input type="date" class="form-control" id="piDate" placeholder=" Ex-Mil Date" v-model="fields.shipment_date" required>
                                        <label for="piDate"> Ex-Mil Date</label>
                                    </div>
                                </div>
                                <div class='col-xs-12 col-sm-2'>
                                    <div class="form-group has-float-label has-required mb-0">
                                        <input type="date" class="form-control" id="assort-date" placeholder="Assort Date" v-model="fields.assort_date" required>
                                        <label for="assort-date">Assort Date</label>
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
        name: "BookingGreige",
        data() {
            return {
                url: window.location.origin,
            }
        },
        props:['getdata', 'summary', 'fields'],
        created(){
            setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
            this.fields.description = this.summary.item_description;
            this.fields.assort_date = this.fields.shipment_date
        },
        methods:{
            changeConsumption(item){
                if(parseFloat(item.booking_consumption) > parseFloat(item.unit_consumption)){
                    $.notify("The booking consumption can't exceed the unit consumption!", 'error');
                    item.booking_consumption = item.unit_consumption;
                }
                item.booking_max_qty = Math.round(item.booking_consumption*item.garments_qty);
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
                if(Math.round(item.booking_qty) > Math.round(item.booking_max_qty)){
                    $.notify("The booking qty can't exceed the booking required qty!", 'error');
                    item.booking_qty = Math.round(item.booking_max_qty);
                }
                this.changeSummary(item);
            },
            changeSummary(item){
                item.booking_value = parseFloat(item.booking_unit_price * item.booking_qty).toFixed(4)
            },
            formSubmit(){
                $('.app-loader').show();
                this.fields.data = this.getdata;
                this.fields.summary = this.summary;
                axios.post(this.url+'/merch/order-greige-tracking', this.fields)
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
        mounted(){
            //
        }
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
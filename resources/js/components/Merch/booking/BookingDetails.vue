<template>
    <div class="load-costing">
        <div class="page-content content-show table-section-content" id="booking-details">
            <div class="panel panel-info border-panel">
                <div class="panel-heading">Order Booking For - <b>{{ summary.supplier_name }}</b></div>
                <div class="panel-body">
                    <div class="item_section">
                        <div v-for="(details, f) in getdata" :key="f">
                            <div class="panel border-1">
                                <div class="panel-body pb-0 ">
                                    <div class='row'>
                                        <div class="col-sm-9">
                                            <div class="row">
                                                <div class='col-xs-12 col-sm-2 pr-0'>
                                                    <div class="form-group has-float-label">
                                                        <input type="text" class="form-control" id="order-no" :value="summary.order_code" placeholder="Order No" autocomplete="off" readonly>
                                                        <label for="order-no">Order No</label>
                                                    </div>
                                                </div>
                                                <div class='col-xs-12 col-sm-3 pr-0'>
                                                    <div class="form-group has-float-label">
                                                        <input type="text" class="form-control" id="item-name" :value="summary.item_name" placeholder="Item Name" readonly>
                                                        <label for="item-name">Item Name</label>
                                                    </div>
                                                </div>
                                                
                                                <div class='col-sm-7'>
                                                    <div class="form-group has-float-label">
                                                        <input type="text" class="form-control" id="article" :value="summary.article_name" placeholder="Article" readonly>
                                                        <label for="article">Article </label>
                                                    </div>
                                                </div>
                                                <div class='col-xs-12 col-sm-2 pr-0'>
                                                    <div class="form-group has-float-label">
                                                        <input type="text" class="form-control" id="uom" :value="summary.uom" placeholder="UOM" autocomplete="off" readonly>
                                                        <label for="uom">UOM</label>
                                                    </div>
                                                </div>
                                                
                                                <div class='col-xs-12 col-sm-3 pr-0'>
                                                    <div class="form-group has-float-label">
                                                        <input type="text" class="form-control" id="unit-consumption" :value="summary.unit_consumption" placeholder="Unit Consumption" autocomplete="off" readonly>
                                                        <label for="unit-consumption">Unit Consumption</label>
                                                    </div>
                                                </div>
                                                <div class='col-xs-12 col-sm-2 pr-0'>
                                                    <div class="form-group has-float-label">
                                                        <input type="text" class="form-control" id="unit-price" :value="summary.precost_unit_price" placeholder="Unit Price" autocomplete="off" readonly>
                                                        <label for="unit-price">Unit Price</label>
                                                    </div>
                                                </div>
                                                <div class='col-xs-12 col-sm-2 pr-0'>
                                                    <div class="form-group has-float-label">
                                                        <input type="text" class="form-control" id="total-price" :value="summary.total_price" placeholder="Total Price" autocomplete="off" readonly>
                                                        <label for="total-price">Total Price</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class='pr0'>
                                                <div class="form-group has-float-label">
                                                    <textarea v-model="summary.item_description" id="description" class="form-control" rows="3"></textarea>
                                                    <label for="description">Item Description</label>
                                                </div>
                                            </div>
                                        </div>
                                        
                                    </div>
                                    <div class="row">
                                        <table class="table table-bordered table-hover table-fixed table-head table-quick fixed_making" id="itemList">
                                            <thead>
                                                <tr class="text-center active">
                                                    <th class="vertical-align">Size</th>
                                                    <!-- <th class="vertical-align">UOM</th>
                                                    <th class="vertical-align" width="100">Unit Consumption</th>
                                                    <th class="vertical-align">Unit Price</th>
                                                    <th class="vertical-align">Total Price</th> -->
                                                    <th class="vertical-align">Garments Qty</th>
                                                    <th class="vertical-align" width="100">Booking Consumption</th>
                                                    <th class="vertical-align" width="100">Booking Unit Price</th>
                                                    <th class="vertical-align" width="100">Booking Total Price</th>
                                                    <th class="vertical-align" width="80">Price Variation</th>
                                                    <th class="vertical-align">Required Qty</th>
                                                    <th class="vertical-align" width="120">Booking Qty</th>
                                                    <th class="vertical-align" width="120">Booking Required Qty</th>
                                                    <th class="vertical-align">Total Value</th>
                                                    <th class="vertical-align">Booking Value</th>
                                                </tr>
                                            </thead>
                                            <tbody class="xyz-body" v-for="orderDeta in details.orderDetails">
                                                
                                                <template v-if="orderDeta.orderBom.depends_on === '1'" v-for="(item,k) in orderDeta.orderPo">
                                                    <tr class="type-active" v-if="orderDeta.orderBom.depends_on === '1'">
                                                        <td colspan="15">
                                                            <h4 class="capilize"><a data-toggle="tooltip" data-placement="top" title="" data-original-title="Garments Color"  class="number fwb">{{ item.color_name }}</a>
                                                            </h4> 
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <p v-if="orderDeta.orderBom.depends_on === '2' || orderDeta.orderBom.depends_on === '3'">
                                                                
                                                            </p>
                                                            <p v-else> - </p>
                                                        </td>
                                                        <!-- <td>{{ orderDeta.orderBom.uom }}</td>
                                                        <td> {{ orderDeta.orderBom.unit_consumption }}</td>
                                                        <td> {{ orderDeta.orderBom.precost_unit_price }}</td>
                                                        <td> {{ orderDeta.orderBom.total_price }}</td> -->
                                                        <td> {{ item.qty }}</td>
                                                
                                                        <td class="table-warning"> 
                                                            <input type="number" step="any" v-model="item.booking_consumption" class="form-control cursor-pointer" @input="changeConsumption(orderDeta.orderBom)">
                                                        </td>
                                                        
                                                        <td class="table-warning"> 
                                                            <input type="number" step="any" v-model="item.booking_unit_price" class="form-control cursor-pointer" @input="changePrice(orderDeta.orderBom)">
                                                        </td>
                                                        <td>{{ item.total_booking_price }}</td>
                                                        <td>{{ item.variation_unit_price }}</td>
                                                        <td> <a >{{ item.req_qty }}</a></td>
                                                        <td class="table-warning"> 
                                                            <input type="number" step="any" v-model="item.booking_qty" class="form-control cursor-pointer" @input="changeQty(item)">
                                                        </td>
                                                        <td> {{ item.req_value }}</td>
                                                        <td> {{ item.req_value }}</td>
                                                        <td> {{ item.booking_value }}</td>
                                                    </tr>
                                                </template>
                                                <tr>
                                                    <td><h4 class="capilize fwb">Total</h4></td>
                                                    <!-- <td class="fwb">{{ orderDeta.orderBom.unit_consumption }}</td>
                                                    <td class="fwb">{{ orderDeta.orderBom.precost_unit_price }}</td>
                                                    <td class="fwb">{{ orderDeta.orderBom.total_price }}</td> -->
                                                    <td class="fwb">{{ orderDeta.total_garments }}</td>
                                                    <td class="fwb">{{ orderDeta.total_garments }}</td>
                                                    <td class="fwb">{{ orderDeta.total_garments }}</td>
                                                    <td class="fwb">{{ orderDeta.total_garments }}</td>
                                                    <td class="fwb">{{ orderDeta.total_garments }}</td>
                                                    <td class="fwb">{{ orderDeta.total_req_qty }}</td>
                                                    <td class="fwb">{{ orderDeta.total_req_qty }}</td>
                                                    <td class="fwb">{{ orderDeta.total_req_qty }}</td>
                                                    <td class="fwb">{{ orderDeta.total_req_value }}</td>
                                                    <td class="fwb">{{ orderDeta.total_req_value }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <br>
                        </div>
                        
                    </div>  
                    <div class="panel panel-info border-panel">
                        <div class="panel-body">
                            <div class='row'>
                                <div class='col-xs-12 col-sm-6'>
                                    <div class="form-group has-float-label mb-0">
                                        <textarea v-model="fields.remarks" id="remarks" class="form-control" rows="2"></textarea>
                                        <label for="remarks">Remarks</label>
                                    </div>
                                </div> 
                                <!-- <div class='col-xs-12 col-sm-4 pr0'>
                                    <div class="form-group has-float-label mb-0">
                                        <textarea v-model="summary.description" id="description" class="form-control" rows="2"></textarea>
                                        <label for="description">Description</label>
                                    </div>
                                </div>  -->
                                <div class='col-sm-2 pr-0'>
                                    <div class="form-group has-float-label mb-0">
                                        <v-select v-model="booking_supplier_id" :options="suppliers" label="sup_name" :reduce="sup_name=>sup_name.sup_id" placeholder="Choose Supplier..." id="booking-supplier">
                                            <template slot="option.sup_id" slot-scope="option">
                                              <div style="display: flex; align-items: baseline">
                                                <p>{{ option.sup_name }}</p>
                                              </div>
                                            </template>
                                        </v-select>
                                        <label for="booking-supplier">Booking Supplier </label>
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
                booking_supplier_id : ''
            }
        },
        props:['getdata', 'summary', 'fields', 'suppliers'],
        created(){
            setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
            setTimeout(function(){
                $('html, body').animate({
                    scrollTop: $("#booking-details").offset().top
                }, 2000);
            }, 400);
            this.summary.total_price = parseFloat(this.summary.unit_consumption * this.summary.precost_unit_price).toFixed(4);
            this.booking_supplier_id = this.fields.supplier_id;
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
    .type-active {
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
    }
</style>
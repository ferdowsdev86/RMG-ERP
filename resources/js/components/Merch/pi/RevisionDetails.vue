<template>
    <div class="load-costing">
        <div class="page-content content-show table-section-content" id="booking-details">
            <div class="panel-section">
                <div class="row">
                    <div class="col-xs-12 col-sm-2">
                        <div class="form-group has-float-label has-required">
                            <input type="text" class="form-control" id="pi-no"
                                placeholder="Enter PI Number..." v-model="getdata.pi_no" required
                                autocomplete="off" />
                            <label for="pi-no">PI No.</label>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-2">
                        <div class="form-group has-float-label has-required">
                            <input type="date" class="form-control" id="piDate" placeholder="PI Date"
                                :value="getdata.pi_date" readonly />
                            <label for="piDate">PI Date</label>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="form-group has-float-label has-required">
                            <input type="text" class="form-control" id="pi-category" placeholder="PI Category" :value="getdata.pi_category" readonly />
                            <label for="pi-category">PI Category </label>
                        </div>
                    </div>
                    
                    <div class="col-xs-12 col-sm-4">
                        <!-- <div class="form-group has-float-label mb-0">
                            <input type="file" class="form-control" id="pi-file" placeholder="PI file"
                                @change="fileChange" />
                            <label for="pi-file">PI Upload</label>
                        </div> -->
                    </div>
                    <!-- <div class="col-xs-12 col-sm-2">
                        <div class="form-group has-float-label mb-0">
                            <input type="text" class="form-control" id="hs_code"
                                v-model="inputs.hs_code" />
                            <label for="hs_code">HS Code</label>
                        </div>
                    </div> -->
                </div>
                <div class="item_section">
                    <div v-for="(details, f) in getdata.piDetails" :key="f">
                        <div class="panel border-1">
                            <div class="panel-body pb-0" :class="(details.depends_on === '2' || details.depends_on === '3')?'fixed_making':''">
                                <div class='row'>
                                    <div class="col-sm-9">
                                        <div class="row">
                                            <div class='col-xs-12 col-sm-2 pr-0'>
                                                <div class="form-group has-float-label">
                                                    <input type="text" class="form-control" id="order-no" :value="details.order_code" placeholder="Order No" autocomplete="off" readonly>
                                                    <label for="order-no">Order No</label>
                                                </div>
                                            </div>
                                            <div class='col-xs-12 col-sm-2 pr-0'>
                                                <div class="form-group has-float-label">
                                                    <input type="text" class="form-control" id="item-name" :value="details.item_name" placeholder="Item Name" readonly>
                                                    <label for="item-name">Item Name</label>
                                                </div>
                                            </div>

                                            <div class='col-sm-4 pr-0'>
                                                <div class="form-group has-float-label">
                                                    <input type="text" class="form-control" id="article" :value="details.article_name" placeholder="Article" readonly>
                                                    <label for="article">Article </label>
                                                </div>
                                            </div>
                                            <div class='col-xs-12 col-sm-2 pr-0'>
                                                <div class="form-group has-float-label">
                                                    <input type="text" class="form-control" id="uom" :value="details.uom_name" placeholder="UOM" autocomplete="off" readonly>
                                                    <label for="uom">UOM</label>
                                                </div>
                                            </div>

                                            <div class='col-xs-12 col-sm-2 pr-0'>
                                                <div class="form-group has-float-label" v-if="details.mr_cat_item_mcat_id === '1'">
                                                    <input type="text" class="form-control" id="width" :value="details.size" placeholder="Width" autocomplete="off" readonly>
                                                    <label for="width">Width</label>
                                                </div>
                                            </div>

                                        </div>

                                    </div>
                                    <div class="col-sm-3">
                                        
                                    </div>

                                </div>
                                <div class="row ">
                                    <table class="table table-bordered table-hover table-fixed table-head table-fiexed-section " id="itemList">
                                        <thead class="top_fixed_area">

                                            <tr class="text-center active ">
                                                <th class="vertical-align" v-if="details.depends_on !== '0' && details.depends_on !== ''">
                                                    <p v-if="details.depends_on === '1' || details.depends_on === '3'">Color</p>
                                                    <p v-if="details.depends_on === '2' || details.depends_on === '3'">Size</p>
                                                </th>
                                                <template v-else>
                                                    <th class="vertical-align">Color</th>
                                                    <th class="vertical-align">Size</th>
                                                </template>
                                                <th class="vertical-align" width="120">Garments Qty</th>
                                                <th class="vertical-align" width="120">Unit Consumption</th>
                                                <th class="vertical-align" width="120">Unit Price</th>
                                                <th class="vertical-align" width="120">Revision Unit Price</th>
                                                <th class="vertical-align" width="120">Total Price</th>
                                                <th class="vertical-align" width="100">PI Qty</th>
                                                <th class="vertical-align" width="140">PI Value</th>
                                                <th class="vertical-align" width="120">PI Revision Value</th>
                                            </tr>
                                        </thead>
                                        <tbody class="xyz-body ">
                                            <template v-if="details.depends_on === '0'">
                                                <tr>
                                                    <td class="text-right"> {{ details.color_name }}</td>
                                                    <td class="text-right"> {{ details.size }}</td>

                                                    <td class="text-right">
                                                        {{ details.garments_qty }}
                                                    </td>

                                                    <td class="text-right">
                                                        {{ details.consumption }}
                                                    </td>
                                                    <td>{{ details.pi_unit_price }}</td>
                                                    <td class="table-warning" >
                                                        <input type="number" step="any" v-model="details.pi_unit_price" class="form-control cursor-pointer" @input="changeSinPrice(details)">
                                                    </td>
                                                    <td>{{ details.total_pi_price }}</td>
                                                    
                                                    <td class="text-right"> {{ details.pi_qty }}</td>
                                                    <td class="text-right"> {{ details.pi_value }}</td>
                                                    <td class="table-warning">
                                                        <input type="number" step="any" v-model="details.pi_value" class="form-control cursor-pointer" @input="changeSinValue(details)">
                                                    </td>
                                                </tr>
                                            </template>
                                            <template v-if="details.depends_on === '1'" v-for="(item,k) in details.po_size_details">
                                                <tr>
                                                    <td>
                                                        <p>
                                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Garments Color"  class="number fwb">
                                                            {{ item.clr_name }}
                                                            </a>
                                                        </p>
                                                        <p>
                                                            <a v-if="item.remarks !== null && inputs.buyer_id === '68'" data-toggle="tooltip" data-placement="top" title="" data-original-title="PC9"  class="number fwb">
                                                            {{ item.remarks }}  &nbsp; | &nbsp;
                                                            </a>
                                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Color Name"  class="number fwb">
                                                            {{ item.additional_color }}
                                                            </a>
                                                        </p>
                                                    </td>
                                                    <td class="text-right">
                                                        {{ item.garment_qty }}
                                                    </td>
                                                    <td class="text-right">
                                                        {{ item.pi_unit_consumption }}
                                                    </td>
                                                    <td>{{ item.pi_price }}</td>
                                                    <td class="table-warning" :class="item.price_status">
                                                        <input type="number" step="any" v-model="item.pi_price" class="form-control cursor-pointer" @input="changePrice(k,details.po_size_details, details)">
                                                    </td>
                                                    <td>{{ item.total_pi_price }}</td>
                                                    
                                                    <td class="text-right"> {{ item.pi_qty }}</td>
                                                    <td class="text-right"> {{ item.pi_value }}</td>
                                                    <td class="table-warning text-right">
                                                        <input type="number" step="any" v-model="item.pi_value" class="form-control cursor-pointer" @input="onChangeValue(k,details.po_size_details, details)">
                                                    </td>
                                                </tr>
                                            </template>
                                            <template v-if="details.depends_on === '2'" v-for="(item,k) in details.po_size_details">
                                                <tr>
                                                    <td>
                                                        <p>
                                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Garments Color"  class="number fwb">
                                                                {{ item.size }}
                                                            </a>
                                                        </p>
                                                    </td>

                                                    <td class="text-right"> {{ item.garment_qty }}</td>
                                                    <td class="text-right"> {{ item.pi_unit_consumption }}</td>
                                                    <td>{{ item.pi_price }}</td>
                                                    <td class="table-warning" :class="item.price_status">
                                                        <input type="number" step="any" v-model="item.pi_price" class="form-control cursor-pointer" @input="changePrice(k,details.po_size_details, details)">
                                                    </td>
                                                    <td>{{ item.total_pi_price }}</td>
                                                    <td class="text-right"> {{ item.pi_qty }}</td>
                                                    
                                                    <td class="text-right"> {{ item.pi_value }}</td>
                                                    <td class="table-warning text-right">
                                                        <input type="number" step="any" v-model="item.pi_value" class="form-control cursor-pointer" @input="onChangeValue(k,details.po_size_details, details)">
                                                    </td>
                                                </tr>
                                            </template>
                                            <template v-if="details.depends_on === '3'" v-for="(po,k) in details.po_size_details">
                                                <tr class="type-active top_fixed_area">
                                                    <td colspan="8">
                                                        <h4 class="capilize" >
                                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Garments Color"  class="number fwb">
                                                                {{ k }}
                                                            </a>
                                                        </h4>
                                                    </td>
                                                </tr>
                                                <template v-for="(item, k) in po">
                                                    <tr>
                                                        <td>
                                                            <p>
                                                                <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Garments Size"  class="number fwb">
                                                                    {{ item.size }}
                                                                </a>
                                                            </p>
                                                        </td>


                                                        <td class="text-right"> {{ item.garment_qty }}</td>
                                                        <td class="text-right"> {{ item.pi_unit_consumption }}</td>
                                                        <td>{{ item.pi_price }}</td>
                                                        <td class="table-warning" :class="item.price_status">
                                                            <input type="number" step="any" v-model="item.pi_price" class="form-control cursor-pointer" @input="changeMultiPrice(k,details.po_size_details, details)">
                                                        </td>
                                                        <td>{{ item.total_pi_price }}</td>
                                                        <td class="text-right"> {{ item.pi_qty }}</td>
                                                        <td class="text-right"> {{ item.pi_value }}</td>
                                                        <td class="table-warning text-right"> 
                                                            <input type="number" step="any" v-model="item.pi_value" class="form-control cursor-pointer" @input="changeMultiValue(k,details.po_size_details, details)">
                                                        </td>
                                                    </tr>
                                                </template>
                                            </template>
                                            <tr v-if="details.depends_on !== '' && details.depends_on > 0 ">
                                                <td class="tsticky-bottom"><h4 class="capilize fwb">Total</h4></td>
                                                <td class="fwb tsticky-bottom text-right">
                                                    <p >{{ details.total_garments }}</p>
                                                </td>
                                                <td class="fwb tsticky-bottom text-right">
                                                    <p>{{ details.consumption }}</p>
                                                </td>
                                                <td class="fwb tsticky-bottom">{{ details.pi_unit_price }}</td>
                                                <td class="fwb tsticky-bottom">{{ details.pi_unit_price }}</td>
                                                <td class="fwb tsticky-bottom">
                                                    <p >{{ details.total_pi_price }}</p>
                                                </td>
                                                
                                                <td class="fwb text-right tsticky-bottom">
                                                    <p>{{ details.pi_qty }}</p>
                                                </td>
                                                <td class="fwb text-right tsticky-bottom">
                                                    <p>{{ details.pi_value }}</p>
                                                </td>
                                                <td class="fwb text-right tsticky-bottom">
                                                    <p>{{ details.pi_value }}</p>
                                                </td>
                                                
                                            </tr>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="panel panel-info border-panel">
                    <div class="panel-body">
                        <div class='row'>
                            <div class='col-xs-12 col-sm-4'>
                                <!-- <div class="form-group has-float-label mb-0">
                                    <textarea v-model="getdata.remarks" id="remarks" class="form-control" rows="2"></textarea>
                                    <label for="remarks">Remarks</label>
                                </div> -->
                            </div>
                            <div class='col-sm-2 pr-0'>
                                <!-- <div class="form-group has-float-label has-required mb-0">
                                    <input type="number" step="any" class="form-control" id="total-garments" placeholder="Total Garments Qty" v-model="cal_summary.garment_qty" required readonly>
                                    <label for="total-garments"> Total Garments</label>
                                </div> -->
                            </div>
                            <div class='col-sm-2 pr-0'>
                                <div class="form-group has-float-label has-required mb-0">
                                    <input type="number" step="any" class="form-control" id="total-value" placeholder="Total Value" v-model="cal_summary.value" required readonly>
                                    <label for="total-value"> Total Pi Value</label>
                                </div>
                            </div>
                            <div class='col-sm-2 pr-0'>
                                <div class="form-group has-float-label has-required mb-0">
                                    <input type="number" step="any" class="form-control" id="total-value" placeholder="Total Value" v-model="cal_summary.value" required readonly>
                                    <label for="total-value"> Total Revision Value</label>
                                </div>
                            </div>
                            <div class='col-xs-12 col-sm-2 pr0'>

                                <div class="submit-invoice invoice-save-btn pull-right">
                                    <button type="button" class="btn btn-outline-success" @click="formSubmit()"> <i class="fa fa-save"></i> Update</button>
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
        name: "PiInfoRevision",
        data() {
            return {
                url: window.location.origin,
                booking_supplier_id : '',
                garmentFlag: true,
                comsumptionFlag: true,
                priceFlag: true,
                qtyFlag: true,
                attachments:"",
                cal_summary: {
                    qty: 0,
                    value: 0,
                    garment_qty: 0
                }

            }
        },
        props:['getdata', 'ship_modes', 'pi_categories','inputs'],
        created(){
            setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
            setTimeout(function(){
                $('html, body').animate({
                    scrollTop: $("#booking-details").offset().top
                }, 2000);
            }, 400);
            // this.summary.total_price = parseFloat(this.summary.unit_consumption * this.summary.precost_unit_price).toFixed(4);
            // this.fields.shipment_date = this.booking_master.delivery_date;
            // this.summaryCalChange();
        },
        mounted() {

        },
        methods:{
            fileChange(e){
                this.attachments = e.target.files[0];
            },
            summaryCalChange(){
                let totalVa = 0;
                let totalQty = 0;
                let garmentQty = 0;
                $.each(this.getdata, function(index, details){
                    $.each(details.piDetails, function(index1, orderDeta) {
                        if(parseInt(orderDeta.orderBom.depends_on) > 0){
                            totalVa += parseFloat(orderDeta.total_book_value);
                            totalQty += parseFloat(orderDeta.pi_qty);
                            garmentQty += parseFloat(orderDeta.total_garments);
                        }else{
                            totalVa += parseFloat(orderDeta.orderBom.total_booking_value);
                            totalQty += parseFloat(orderDeta.orderBom.booking_qty);
                            garmentQty += parseFloat(orderDeta.orderBom.garments_qty);
                        }
                    });
                });
                this.cal_summary.qty = parseFloat(totalQty);
                this.cal_summary.value = parseFloat(totalVa).toFixed(2);
                this.cal_summary.garment_qty = parseInt(garmentQty);
            },
            changeGarmentQty(key, items, details){
                let garmentQty = 0;
                $.each(items, function(index, val){
                    if(val.garment_qty !== ''){
                        garmentQty += parseFloat(val.garment_qty);
                    }
                });
                details.garments_qty = garmentQty;
                this.changeConsumption(key, items, details)
            },
            changeConsumption(key, items, details){
                let item = items[key];
                let total = 0;
                let bookingConsum = 0;
                let bookingMaxQty = 0;
                let piQty = 0;
                let piValue = 0;
                let totalPrice = 0;
                $.each(items, function(index, val){
                    if(val.pi_unit_consumption !== ''){
                        val.pi_qty = Math.round(val.pi_unit_consumption*val.garment_qty);
                        if(details.uom_name === 'gross'){
                            val.pi_qty = parseFloat((val.pi_unit_consumption*val.garment_qty)/144).toFixed(2);
                        }
                        if(typeof details.increase_status !== 'undefined' && details.increase_status === 1){
                            $.each(details.buyer_items, function(index, el) {
                                let toQty = el.to_qty !== null?el.to_qty:100000;
                                if (val.pi_qty >= el.form_qty && val.pi_qty <= toQty) {
                                    val.pi_qty = parseFloat(val.pi_qty) + parseFloat(el.extra_qty);
                                    // break;
                                    return false;
                                }
                            });
                        }
                        val.total_pi_price = parseFloat(val.pi_price*val.pi_unit_consumption).toFixed(4);
                        
                        val.pi_value = parseFloat(val.pi_price*val.pi_qty).toFixed(2);
                        total += parseFloat(parseFloat(val.pi_unit_consumption).toFixed(4));
                        totalPrice += parseFloat(val.total_pi_price);
                        piQty += parseFloat(val.pi_qty);
                        bookingMaxQty += parseFloat(val.bk_qty);
                        piValue += parseFloat(val.pi_value);
                    }
                });
                if(parseFloat(total) > 0){
                    details.consumption = parseFloat(parseFloat(total)/items.length).toFixed(4);
                }
                if(parseFloat(details.consumption) > parseFloat(details.bk_consumption)){
                    $.notify("The PI consumption can't exceed the booking consumption!", 'error');
                    this.comsumptionFlag = false;
                    item.consumption_status = 'table-danger';
                }else{
                    this.comsumptionFlag = true;
                    $.each(items, function(index, val){
                        val.consumption_status = 'table-warning';
                    });
                }
                if(parseFloat(totalPrice) > 0){
                    details.total_pi_price = parseFloat(totalPrice/items.length).toFixed(4);
                }
                if(parseFloat(piQty) > 0){
                    if(details.uom_name === 'gross'){
                        details.pi_qty = parseFloat(piQty).toFixed(2);
                    }else{
                        details.pi_qty = Math.round(piQty);
                    }
                }

                if(parseFloat(piValue) > 0){
                    details.pi_value = parseFloat(parseFloat(piValue)).toFixed(2);
                }

            },
            changePrice(key, items, itemSum){
                // console.log(key, items, req, itemSum)
                let item = items[key];
                let total = 0;
                let piValue = 0;
                let totalPrice = 0;
                $.each(items, function(index, val){
                    if(val.pi_price !== ''){
                        val.total_pi_price = parseFloat(val.pi_unit_consumption*val.pi_price).toFixed(4);
                        
                        val.pi_value = parseFloat(val.pi_price*val.pi_qty).toFixed(2);
                        total += parseFloat(parseFloat(val.pi_price).toFixed(4));
                        totalPrice += parseFloat(val.total_pi_price);
                        piValue += parseFloat(val.pi_value);
                    }
                });

                if(parseFloat(totalPrice) > 0){
                    itemSum.total_pi_price = parseFloat(parseFloat(totalPrice)/items.length).toFixed(4);
                    

                }
                
                if(parseFloat(total) > 0){
                    itemSum.pi_unit_price = parseFloat(total/items.length).toFixed(4);
                }

                if(parseFloat(piValue) > 0){
                    itemSum.pi_value = parseFloat(piValue).toFixed(2);
                }
            },
            changeQty(key, items, itemSum){
                let item = items[key];
                if(parseFloat(item.pi_qty) > parseFloat(item.bk_qty)){
                    $.notify("The PI qty can't exceed the booking required qty!", 'error');
                    item.pi_qty = item.bk_qty;
                }
                item.pi_value = parseFloat(item.pi_price*item.pi_qty).toFixed(2);
                let piQty = 0;
                $.each(items, function(index, val){
                    if(val.pi_qty !== ''){
                        piQty += parseFloat(val.pi_qty);
                    }
                });
                if(itemSum.uom_name === 'gross'){
                    itemSum.pi_qty = parseFloat(piQty).toFixed(2)
                }else{
                    itemSum.pi_qty = Math.round(piQty);
                }
                
                
                itemSum.pi_value = parseFloat(parseFloat(itemSum.pi_qty * itemSum.pi_unit_price)).toFixed(2);
            },
            changeMultiConsumption(key, items, details){
                let item = items[key];
                let total = 0;
                let bookingConsum = 0;
                let bookingMaxQty = 0;
                let piQty = 0;
                let piValue = 0;
                let totalPrice = 0;
                let itemCount = 0;
                $.each(items, function(index, sitem){
                    $.each(sitem, function(index, val){
                        if(val.pi_unit_consumption !== ''){
                            itemCount += 1;
                            val.pi_qty = Math.round(val.pi_unit_consumption*val.garment_qty);
                            if(details.uom_name === 'gross'){
                                val.pi_qty = parseFloat((val.pi_unit_consumption*val.garment_qty)/144).toFixed(2);
                            }
                            val.total_pi_price = parseFloat(val.pi_price*val.pi_unit_consumption).toFixed(4);
                            
                            val.pi_value = parseFloat(val.pi_price*val.pi_qty).toFixed(2);
                            total += parseFloat(parseFloat(val.pi_unit_consumption).toFixed(4));
                            totalPrice += parseFloat(val.total_pi_price);
                            piQty += parseFloat(val.pi_qty);
                            bookingMaxQty += parseFloat(val.bk_qty);
                            piValue += parseFloat(val.pi_value);
                        }
                    });
                });

                if(parseFloat(total) > 0){
                    details.consumption = parseFloat(parseFloat(total)/itemCount).toFixed(4);
                }
                if(parseFloat(details.consumption) > parseFloat(details.bk_consumption)){
                    $.notify("The PI consumption can't exceed the booking consumption!", 'error');
                    this.comsumptionFlag = false;
                    item.consumption_status = 'table-danger';
                }else{
                    this.comsumptionFlag = true;
                    $.each(items, function(index, sitem){
                        $.each(sitem, function(index, val){
                            val.consumption_status = 'table-warning';
                        });
                    });

                }
                if(parseFloat(totalPrice) > 0){
                    details.total_pi_price = parseFloat(totalPrice/itemCount).toFixed(4);
                }
                if(parseFloat(piQty) > 0){
                    if(details.uom_name === 'gross'){
                        details.pi_qty = parseFloat(piQty).toFixed(2);
                    }else{
                        details.pi_qty = Math.round(piQty);
                    }
                }

                if(parseFloat(piValue) > 0){
                    details.pi_value = parseFloat(parseFloat(piValue)).toFixed(2);
                }

            },
            changeMultiPrice(key, items, itemSum){
                // console.log(key, items, req, itemSum)
                let item = items[key];
                let total = 0;
                let piValue = 0;
                let totalPrice = 0;
                let itemCount = 0;
                $.each(items, function(index, sitem){
                    $.each(sitem, function(index, val){
                        if(val.pi_price !== ''){
                            itemCount += 1;
                            val.total_pi_price = parseFloat(val.pi_unit_consumption*val.pi_price).toFixed(4);
                            
                            val.pi_value = parseFloat(val.pi_price*val.pi_qty).toFixed(2);
                            total += parseFloat(parseFloat(val.pi_price).toFixed(4));
                            totalPrice += parseFloat(val.total_pi_price);
                            piValue += parseFloat(val.pi_value);
                        }
                    });
                });

                if(parseFloat(totalPrice) > 0){
                    itemSum.total_pi_price = parseFloat(parseFloat(totalPrice)/itemCount).toFixed(4);
                    

                }
                
                if(parseFloat(total) > 0){
                    itemSum.pi_unit_price = parseFloat(total/itemCount).toFixed(4);
                }

                if(parseFloat(piValue) > 0){
                    itemSum.pi_value = parseFloat(piValue).toFixed(2);
                }
            },
            changeMultiQty(key, multiItems, items, itemSum){
                let item = items[key];
                if(parseFloat(item.pi_qty) > parseFloat(item.bk_qty)){
                    $.notify("The PI qty can't exceed the booking required qty!", 'error');
                    item.pi_qty = item.bk_qty;
                }
                item.pi_value = parseFloat(item.pi_price*item.pi_qty).toFixed(2);
                let piQty = 0;
                $.each(multiItems, function(index, sitem){
                    $.each(sitem, function(index, val){
                        if(val.pi_qty !== ''){
                            piQty += parseFloat(val.pi_qty);
                        }
                    });
                });
                if(itemSum.uom_name === 'gross'){
                    itemSum.pi_qty = parseFloat(piQty).toFixed(2);
                }else{
                    itemSum.pi_qty = Math.round(piQty);
                }
                
                itemSum.pi_value = parseFloat(parseFloat(itemSum.pi_qty * itemSum.pi_unit_price)).toFixed(2);
            },
            changeSummary(item){
                item.pi_value = parseFloat(item.pi_unit_price * item.pi_qty).toFixed(2);
            },
            changeSinGarmentQty(item){
                this.changeSinConsumption(item);
            },
            changeSinConsumption(item){
                if(parseFloat(item.consumption) > parseFloat(item.bk_consumption)){
                    $.notify("The PI consumption can't exceed the booking consumption!", 'error');
                    item.consumption = item.bk_consumption;
                }
                item.pi_qty = Math.round(item.consumption*item.garments_qty);

                if(item.uom_name === 'gross'){
                    item.pi_qty = parseFloat((item.consumption*item.garments_qty)/144).toFixed(2);
                }
                this.changeSummary(item);
            },
            changeSinPrice(item){
                if(parseFloat(item.pi_unit_price) > parseFloat(item.booking_unit_price)){
                    $.notify("The PI price can't exceed the booking price!", 'error');
                    item.pi_unit_price = item.booking_unit_price;
                }

                item.total_pi_price = parseFloat(item.consumption*item.pi_unit_price).toFixed(4);

                // item.total_price_variation = parseFloat(item.total_price - item.total_booking_price).toFixed(4);
                this.changeSummary(item);
            },
            changeSinQty(item){
                if(parseFloat(item.booking_qty) > parseFloat(item.total_booking_require_qty)){
                    $.notify("The PI qty can't exceed the booking required qty!", 'error');
                    item.booking_qty = item.total_booking_require_qty;
                }
                this.changeSummary(item);
            },
            formSubmit(){
                let flag = 0;
                if(!this.comsumptionFlag){
                    $.notify("The PI consumption can't exceed the booking consumption!", 'error');
                    flag = 1;
                }
                if(!this.garmentFlag){
                    $.notify("The garment qty can't exceed the costing garment qty!", 'error');
                    flag = 1;
                }
                if(!this.priceFlag){
                    $.notify("The PI price can't exceed the booking price!", 'error');
                    flag = 1;
                }
                if(!this.qtyFlag){
                    $.notify("The PI qty can't exceed the booking required qty!", 'error');
                    flag = 1;
                }
                if(flag === 0){
                    $('.app-loader').show();
                    
                    axios.post(this.url+'/merch/pi-update-common-booking', this.getdata)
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
                }

            },
        },
        mounted(){
            // let self = this;
            // // console.log(this.fields.supplier_id)
            // setTimeout(function(){
            //     self.booking_supplier_id = self.fields.supplier_id;
            // }, 400);
        }
    }
</script>
<style scoped>
    .fixed_making{
        height: calc(45vh);
        overflow: auto;
    }
    .form-control { line-height: 20px;}
    .fixed_making{
        height: calc(48vh);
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
    .top_fixed_area td{
        background: #e5e5e5;
        position: sticky;
        top: 47px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 1;
    }
    .table-fiexed-section thead tr th{
        background: #ceebee;
        position: -webkit-sticky;
        position: sticky;
        top: -16px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 5;
    }
</style>

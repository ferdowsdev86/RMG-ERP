<template>
    <div>
        <div class="section-content">
            <div class="panel">
                <div class="panel-body">
                    <div class="row">
                        <div class='col-sm-3 pr0'>
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.unit_id" :options="attributes.unit" label="hr_unit_name" :reduce="hr_unit_name=>hr_unit_name.hr_unit_id" placeholder="Choose Unit..." id="unit">
                                    <template slot="option.hr_unit_id" slot-scope="option">
                                      <div style="display: flex; align-items: baseline">
                                        <p>{{ option.hr_unit_name }}</p>
                                      </div>
                                    </template>
                                </v-select>
                                <label for="unit">Unit </label>
                            </div>
                        </div>
                        <div class='col-sm-3 pr0'>
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.buyer_id" :options="attributes.buyer" label="b_name" :reduce="b_name=>b_name.b_id" placeholder="Choose Buyer..." id="buyer">
                                    <template slot="option.b_id" slot-scope="option">
                                      <div style="display: flex; align-items: baseline">
                                        <p>{{ option.b_name }}</p>
                                      </div>
                                    </template>
                                </v-select>
                                <label for="buyer">Buyer </label>
                            </div>
                        </div>
                        <div class='col-sm-2 p-0'>
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.supplier_id" :options="attributes.supplier" label="sup_name" :reduce="sup_name=>sup_name.sup_id" placeholder="Choose Supplier..." id="supplier">
                                    <template slot="option.sup_id" slot-scope="option">
                                      <div style="display: flex; align-items: baseline">
                                        <p>{{ option.sup_name }}</p>
                                      </div>
                                    </template>
                                </v-select>
                                <label for="supplier">Supplier </label>
                            </div>
                        </div>
                        <!-- <div class='col-sm-2 pr-0'>
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.booking_category" :options="getBookingCategory" placeholder="Choose Booking category..." id="booking-category">
                                    
                                </v-select>
                                <label for="booking-category">Booking Category </label>
                            </div>
                        </div> -->
                        <div class="col-2">
                            <button type="button" class="btn btn-outline-success btn-md" @click="bookingFilter()"><i class="fa fa-search"></i> Search</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- search load modal -->
        <div class="modal right fade" id="right_modal_common" tabindex="-1" role="dialog" aria-labelledby="right_modal_common">
          <div class="modal-dialog modal-lg right-modal-width" role="document" > 
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row w-100">
                        <div class="col-md-7 d-flex">
                            <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report">
                            <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Choose Booking Item </h5>
                        </div>
                        <div class="col-md-5 d-flex justify-content-end">
                            <div class="icon-input">
                                <input class="form-control float-right" style="width: 250px" type="text" v-model="searchValue" placeholder="Search..." />
                                <i class="fa fa-search"></i>
                            </div>
                            <div>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-body" style="padding-top: 0;">
                    <div class="col-12 h-min-400">
                      <div class="modal-content-result" id="content-result-common">
                        <div v-if="itemLoading" class="animationLoading">
                            <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div>
                        </div>
                        <div v-else class="item_section">
                            <div class="panel">
                                <div class="panel-body">

                                    <table class="table table-bordered table-hover table-fixed table-head table-quick" id="itemList">
                                        <thead>
                                            <tr class="text-center active">
                                                
                                                <th class="vertical-align">Order No </th>
                                                <th class="vertical-align">Season </th>
                                                <th class="vertical-align">Item </th>
                                                <th class="vertical-align">Item Description </th>
                                                <th class="vertical-align">Supplier</th>
                                                <th class="vertical-align">Article</th>
                                                <!-- <th class="vertical-align">Color</th> -->
                                                <th class="vertical-align">Unit Consumption</th>
                                                <th class="vertical-align">UOM</th>
                                                <!-- <th class="vertical-align">Size</th> -->
                                                <!-- <th class="vertical-align">Currency</th> -->
                                                <th class="vertical-align">Unit Price</th>
                                                <th class="vertical-align">Required Qty</th>
                                                <th> &nbsp; </th>
                                            </tr>
                                        </thead>
                                        
                                        <tbody class="xyz-body">
                                            <tr v-for="(item, f) in orderList" :key="f" class="">
                                                
                                                <td> {{ item.order_code }} </td>
                                                <td> {{ item.season_name }} </td>
                                                <td> {{ item.item_name }}</td>
                                                <td>
                                                    {{ item .item_description }}
                                                    <br>
                                                    {{ item.composition }}, {{ item.construction }}
                                                </td>
                                                <td> {{ item.supplier_name }} </td>
                                                <td> {{ item.article_name }}</td>
                                                <!-- <td> {{ item.color_name }}</td> -->
                                                <td> {{ item.unit_consumption }}</td>
                                                <td> {{ item.uom }}</td>
                                                <!-- <td>
                                                    {{ item.tex_count }} - <br>
                                                    {{ item.size }}
                                                </td> -->
                                                <!-- <td> {{ item.currency }}</td> -->
                                                <td> {{ item.precost_unit_price }}</td>
                                                <td> {{ item.precost_req_qty }}</td>
                                                <td class="">
                                                    <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                      <input type="checkbox" class="custom-control-input" :id="'item-'+item.id" v-model="selectedItems" :value="item">
                                                      <label class="custom-control-label" :for="'item-'+item.id"></label>
                                                   </div>
                                                </td>
                                            </tr>
                                            <tr v-if="orderList.length === 0" >
                                                <td colspan="11"> <h4 class="text-center"> No item found! </h4></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>  
                      </div>
                    </div>
                </div>
                <div class="modal-footer">
                  <div class="inner_buttons">
                    <button class=" btn btn-sm btn-outline-success confirm-disbursed" id="modal_data" type="submit" tabindex="0" @click="selectedOk">
                     <i class="las la-check"></i> Done
                    </button>
                    <a class=" prev_btn btn btn-outline-danger btn-sm" data-toggle="tooltip" data-dismiss="modal"><i class="las la-times"></i> Cancel </a>
                   
                  </div>
                </div>
            </div>
          </div>
        </div>
        <div v-if="bookingGreigeFlag">
            <bookingGreige :getdata="getdata" :summary="summary" :fields="fields"></bookingGreige>
        </div>
        <div v-else>
            <!-- Booking details -->
            <div class="load-costing">
                <div class="page-content content-show table-section-content">
                    <div class="panel panel-info border-panel">
                        <div class="panel-heading">Booking Details</div>
                        <div class="panel-body">
                            <div class="item_section fixed_making border-1">
                                <table class="table table-bordered table-hover table-fixed table-head table-quick" id="itemList">
                                    <thead>
                                        <tr class="text-center active">
                                            <th class="vertical-align">Order No </th>
                                            <th class="vertical-align">Season </th>
                                            <th class="vertical-align">Item </th>
                                            <th class="vertical-align">Item Description </th>
                                            <th class="vertical-align">Supplier</th>
                                            <th class="vertical-align">Article</th>
                                            <th class="vertical-align">Unit Consumption</th>
                                            <th class="vertical-align">UOM</th>
                                            <th class="vertical-align">Unit Price</th>
                                            <th class="vertical-align">Garments Qty</th>
                                            <th class="vertical-align">Required Qty</th>
                                            <th class="vertical-align" width="120">Booking Qty</th>
                                            <th class="vertical-align">Total Value</th>
                                        </tr>
                                    </thead>
                                    <tbody v-if="dataLoading">
                                        <tr>
                                            <td colspan="14"><h4 class="text-center">Loading...</h4></td>
                                        </tr>
                                    </tbody>
                                    <tbody v-else class="xyz-body">
                                        <tr v-for="(item, f) in getdata" :key="f" class="">
                                                    
                                            <td> {{ item.order_code }} </td>
                                            <td> {{ item.season_name }} </td>
                                            <td> {{ item.item_name }}</td>
                                            <td>
                                                {{ item .item_description }}
                                                <br>
                                                {{ item.composition }}, {{ item.construction }}
                                            </td>
                                            <td> {{ item.supplier_name }} </td>
                                            <td> {{ item.article_name }}</td>
                                            <!-- <td> {{ item.color_name }}</td> -->
                                            <td> {{ item.unit_consumption }}</td>
                                            <td> {{ item.uom }}</td>
                                            <!-- <td>
                                                {{ item.tex_count }} - <br>
                                                {{ item.size }}
                                            </td> -->
                                            <!-- <td> {{ item.currency }}</td> -->
                                            <td> {{ item.precost_unit_price }}</td>
                                            <td> {{ item.garments_qty }}</td>
                                            <td> {{ item.precost_req_qty }}</td>
                                            <td> 
                                                <input type="number" step="any" :value="item.booking_qty" class="form-control cursor-pointer" @click="selectedBom(item)" readonly>
                                            </td>
                                            <td> {{ item.total_value }}</td>
                                            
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
                                        <div class='col-xs-12 col-sm-8 pr0'>
                                            <div class="form-group has-float-label mb-0">
                                                <textarea v-model="fields.remarks" id="remarks" class="form-control" rows="2"></textarea>
                                                <label for="remarks">Remarks</label>
                                            </div>
                                        </div> 
                                        <div class='col-xs-12 col-sm-2'>
                                            <div class="form-group has-float-label has-required mb-0">
                                                <input type="date" class="form-control" id="piDate" placeholder=" Shipment Date" v-model="fields.shipment_date" required>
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
                            </div> 
                        </div>
                    </div>
                </div>
            </div>
            <!-- breakdown modal -->
            <div class="modal fade apps-modal" id="bomModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content" style="height:auto;width: 75%;left: 12%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 400px;">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                        <div class="content-area p-4">
                            <h4 class="font-weight-bold text-center"> {{ singleBom.item_name }}</h4>
                            <hr>
                            <div class="item_section quick-bom-table">
                                <!-- thread  -->
                                <div v-if="singleBom.item_name === 'Thread'">
                                    <h4> Order No: {{ singleBom.order_code }}</h4>
                                    <hr>
                                    <table class="table table-bordered table-hover table-fixed table-head table-quick" id="itemList">
                                        <thead>
                                            <tr class="text-center active">
                                                <!-- <th class="vertical-align">SL</th> -->
                                                <th class="vertical-align">Tex Name</th>
                                                <th class="vertical-align" width="100">Tex Length</th>
                                                <th class="vertical-align" width="140">Brand</th>
                                                <th class="vertical-align" width="80">Unit Consumption</th>
                                                <th class="vertical-align">UOM</th>
                                                <th class="vertical-align" width="100">Cone Qty</th>
                                                <th width="100" class="vertical-align">Booking Qty</th>
                                            </tr>
                                            
                                        </thead>
                                        <tbody class="xyz-body" v-for="(orderDeta, k) in singleBom.orderDetails">
                                            <template v-for="(d,ck) in orderDeta.orderPo">
                                                <tr class="active">
                                                    <td colspan="7">{{ d.color_name }}</td>
                                                </tr>
                                                <template v-for="(tex, k) in d.texCount">
                                                    <!-- <threadTex :color="d" :texd="tex" :uom="singleBom.uom"></threadTex> -->
                                                    <tr>
                                                        <td> {{ tex.tex_name }} </td>
                                                        <td> {{ tex.length }} </td>
                                                        <td> 
                                                            <v-select v-model="tex.brand" :options="getThreadBrand" placeholder="Choose..." id="item-thread-brand">
                                                            </v-select> </td>
                                                        <td> 
                                                            <input type="number" step="any" class="form-control cursor-pointer" v-model="tex.unit_consumption" @input="thradUnitConsumption(tex, d.qty)">
                                                        </td>
                                                        <td>{{ singleBom.uom }}</td>
                                                        
                                                        <td > {{ tex.req_qty }} </td>
                                                        <td> 
                                                            <input type="number" step="any" class="form-control cursor-pointer" v-model="tex.booking_qty">
                                                        </td>
                                                    </tr>
                                                </template>
                                            </template>
                                            
                                        </tbody>
                                    </table>
                                </div>
                                <div v-else>
                                    <div v-if="singleBom.depends_on === '1' || singleBom.depends_on === '2' || singleBom.depends_on === '0' || singleBom.depends_on === ''">
                                        <table class="table table-bordered table-hover table-fixed table-head table-quick" id="itemList">
                                            <thead>
                                                <tr class="text-center active">
                                                    <th class="vertical-align">SL</th>
                                                    <!-- <th class="vertical-align">Order No </th> -->
                                                    <th class="vertical-align">Description </th>
                                                    <th class="vertical-align">Unit Consumption</th>
                                                    <th class="vertical-align">UOM</th>
                                                    <th class="vertical-align">Color </th>
                                                    <th class="vertical-align">Size </th>
                                                    <th class="vertical-align">Garment Qty </th>
                                                    <th class="vertical-align">Require Qty</th>
                                                    <th width="180" class="vertical-align">Booking Qty</th>
                                                    <th class="vertical-align" v-if="singleBom.item_name === 'Zipper'" width="80">Measurements</th>
                                                </tr>
                                                
                                            </thead>
                                            
                                            <tbody class="xyz-body" v-for="(orderDeta, k) in singleBom.orderDetails">
                                                <tr>
                                                    <td colspan="10">{{ orderDeta.orderBom.order_code }}</td>
                                                </tr>
                                                <template v-if="orderDeta.orderBom.depends_on === '0' || orderDeta.orderBom.depends_on === ''">
                                                    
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
                                                </template>
                                                
                                                <template v-if="orderDeta.orderBom.depends_on === '1'" v-for="(data,k) in orderDeta.orderPo">

                                                    <tr>
                                                        <td>{{k+1}}</td>
                                                        
                                                        <td>
                                                            {{ orderDeta.orderBom.item_description }}
                                                            <br>
                                                            {{ orderDeta.orderBom.composition }}, {{ orderDeta.orderBom.construction }}
                                                        </td>
                                                        <td> {{ orderDeta.orderBom.unit_consumption }}</td>
                                                        <td>{{ orderDeta.orderBom.uom }}</td>

                                                        <td> {{ data.color_name }} </td>
                                                        <td> - </td>
                                                        <td> {{ data.qty }} </td>
                                                        <td> {{ data.req_qty }} </td>
                                                        <td> 
                                                            <input type="number" step="any" class="form-control cursor-pointer" v-model="data.booking_qty">
                                                        </td>
                                                        <td v-if="singleBom.item_name === 'Zipper'">
                                                            <input type="text" step="any" class="form-control cursor-pointer" @input="singleDetailChange()">
                                                        </td>
                                                    </tr>
                                                </template>
                                                <template v-if="orderDeta.orderBom.depends_on === '2'" v-for="(data, k) in orderDeta.poSize">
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
                                                        <td> {{ data.size_name }} </td>
                                                        <td> {{ data.qty }} </td>
                                                        <td> {{ data.req_qty }} </td>
                                                        <td> 
                                                            <input type="number" step="any" class="form-control cursor-pointer" v-model="data.booking_qty">
                                                        </td>
                                                    </tr>
                                                </template>
                                            </tbody>
                                        </table>    
                                    </div>
                                    <div v-if="singleBom.depends_on === '3'">
                                          <table class="table table-bordered table-hover table-fixed table-head table-quick" id="itemList">
                                            <thead>
                                                <tr class="text-center active">
                                                    <th class="vertical-align">SL</th>
                                                    <!-- <th class="vertical-align">Order No </th> -->
                                                    <th class="vertical-align">Description </th>
                                                    <th class="vertical-align">Unit Consumption</th>
                                                    <th class="vertical-align">UOM</th>
                                                    <th class="vertical-align">Color </th>
                                                    <th class="vertical-align">Size </th>
                                                    <th class="vertical-align">Garment Qty </th>
                                                    <th class="vertical-align">Require Qty</th>
                                                    <th width="100" class="vertical-align">Booking Qty</th>
                                                    <th class="vertical-align" v-if="singleBom.item_name === 'Zipper'" width="80">Measurements</th>
                                                </tr>
                                                
                                            </thead>
                                            
                                            <tbody class="xyz-body" v-for="(orderDeta, k) in singleBom.orderDetails">
                                                <tr>
                                                    <td colspan="10">{{ orderDeta.orderBom.order_code }}</td>
                                                </tr>
                                                
                                                <template v-for="(d,ck) in orderDeta.orderPo">
                                                    <template v-for="(data, k) in orderDeta.poSize">
                                                        <tr>
                                                            <td>{{k+1}}</td>
                                                            
                                                            <td>
                                                                {{ orderDeta.orderBom.item_description }}
                                                                <br>
                                                                {{ orderDeta.orderBom.composition }}, {{ orderDeta.orderBom.construction }}
                                                            </td>
                                                            <td> {{ orderDeta.orderBom.unit_consumption }}</td>
                                                            <td>{{ orderDeta.orderBom.uom }}</td>

                                                            <td> {{ d.color_name }} </td>
                                                            <td> {{ data.size_name }} </td>
                                                            
                                                            <td> {{ data.qty }} </td>
                                                            
                                                            <td> {{ data.req_qty }} </td>
                                                            <td> 
                                                                <input type="number" step="any" class="form-control cursor-pointer" v-model="data.booking_qty">
                                                                
                                                            </td>
                                                            <td v-if="singleBom.item_name === 'Zipper'">
                                                                <input type="text" step="any" class="form-control cursor-pointer" @input="singleDetailChange()">
                                                            </td>
                                                        </tr>
                                                    </template>
                                                </template>
                                                
                                            </tbody>
                                        </table>  
                                    </div>
                                </div>
                            </div> 
                            
                            <div class="row">
                                <div class="col-sm-8"></div>
                                <div class="col-sm-2">
                                    <div style="display: flex; justify-content: center;">
                                        <div class="info-box1">
                                            <!-- <p>Total Price</p>  -->
                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Price" class="number"></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="submit-invoice invoice-save-btn pull-right">
                                        <button type="button" class="btn btn-outline-success" @click="seletedDetailsOk"> <i class="fa fa-check"></i> OK &nbsp; </button> 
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
    import moment from 'moment'
    import bookingGreige from './BookingGreige.vue';
    
    export default {
        name: "Booking-Create",
        data() {
            return {
                url: window.location.origin,
                dataLoading: false,
                itemLoading: false,
                fields: {
                    unit_id: '',
                    buyer_id: '',
                    supplier_id: '',
                    shipment_date: '',
                    remarks: '',
                    booking_category: 'Assort',
                },
                inputs: {
                    total_booking_qty: 0,
                    total_booking_value: 0,
                },
                getdata:[],
                getThreadBrand: ['Astra', 'Dual Duty', 'Epic', 'PPC'],
                getBookingCategory: ['Greige', 'Assort'],
                singleBom:{},
                summary:{},
                chooseItem: {},
                searchValue:"",
                selectedItems:[],
                errors: {},
                bookingGreigeFlag: false
            }
        },
        props:['attributes'],
        
        computed:{
            orderList()
            {
                // let resultArray = this.chooseItem;
                let resultArray = $.map(
                    this.chooseItem,
                    function (value, index) {
                        return [value];
                    }
                );
                if (this.searchValue != "" && this.searchValue) {
                    resultArray = resultArray.filter((item) => {
                        return (
                            item.item_name
                            ?.toLowerCase()
                            .includes(
                                this.searchValue.toLowerCase().trim()
                            ) || 
                            item.order_code
                            ?.toLowerCase()
                            .includes(
                                this.searchValue.toLowerCase().trim()
                            )
                        );
                    });
                }
                return resultArray;
            },
        },
        components: {
            bookingGreige,
        },
        created() {
            
        },
        methods:{
            bookingFilter(){
                let flag = 0;
                let message = 'Something wrong, please try again!';
                if(this.fields.unit_id === ''){
                    flag = 1;
                    message = 'Unit fields is required';
                }else if(this.fields.buyer_id === ''){
                    flag = 1;
                    message = 'Buyer fields is required';
                }else if(this.fields.supplier_id === ''){
                    flag = 1;
                    message = 'Supplier fields is required';
                }
                if(flag === 0){
                    $("#right_modal_common").modal('show');
                    this.filterBookSearch();
                }else{
                    $.notify(message, 'error');
                }
            },
            filterBookSearch(){
                this.selectedItems = [];
                this.itemLoading = true;
                axios.get(this.url+'/merch/order-booking-get-item', {
                    params: this.fields,
                })
                .then(response => {
                    // console.log(response.data)
                    if(response.data.type === 'success'){
                        if(response.data.getItems === '' || response.data.booking === null){
                            $.notify('No booking Item found!', 'error');
                            this.chooseItem = '';
                        }else{
                            this.chooseItem = response.data.getItems;
                        }
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                    
                    setTimeout(() => this.itemLoading = false, 500);
                    
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true;
                })
            },
            selectedOk(){
                if(this.selectedItems.length > 0){
                    $('.app-loader').show();
                    let baseUrl = this.url+'/merch/selected-order-item-booking';
                    if(this.fields.booking_category === 'Greige'){
                        baseUrl = this.url+'/merch/selected-order-group-item-booking';
                    }
                    axios.post(baseUrl, this.selectedItems)
                    .then(response => {
                        $('.app-loader').hide();
                        if(this.fields.booking_category == 'Greige'){
                            this.bookingGreigeFlag = true;
                        }else{
                            this.bookingGreigeFlag = false;
                        }
                        console.log(response.data)
                        if(response.data.type === 'success'){
                            this.getdata = response.data.value;
                            this.summary = response.data.summary;
                            $('.close').click();
                        }else{
                            $.notify(response.data.message, response.data.type);
                        }
                    })
                    .catch(error => {
                        $('.app-loader').hide();
                        $.notify("Something wrong, please try again!", 'error');
                        console.log(error)
                    })
                }else{
                    $.notify('No item choose!', 'error');
                }
            },
            checkAllGroup(val){
                if($("#book-"+val).is(':checked')){
                    $('.pay-'+id).each(function() {
                        $(this).prop("checked", true);
                    });
                }else{
                    console.log('no-checked');
                }

            },
            selectedBom(item){
                this.singleBom = item;
                $("#bomModal").modal('show')
            },
            changePrice(category, key){
                let qty = this.getdata.details[category][key].pi_qty??0;
                let price = this.getdata.details[category][key].pi_price??0;
                this.getdata.details[category][key].pi_value = parseFloat(qty*price).toFixed(4);
                this.totoalCalculate()
            },
            totoalCalculate(){
                let totalQty = 0;
                let totalValue = 0;
                $.each(this.getdata.details, function(cat, items) {
                    $.each(items, function(index, val) {
                        if(parseFloat(val.pi_price) > 0){
                            totalQty += parseFloat(val.pi_qty);
                            totalValue += parseFloat(val.pi_value);
                        }
                    });
                });
                this.inputs.total_pi_qty = parseFloat(totalQty);
                this.inputs.total_pi_value = parseFloat(totalValue).toFixed(4);
            },
            pivalue: function (qty, price) {
                return parseFloat(qty*price).toFixed(4);
            },
            formSubmit(){
                $('.app-loader').show();
                this.fields.data = this.getdata;
                axios.post(this.url+'/merch/order-booking', this.fields)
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
            thradUnitConsumption(tex, gQty){
                let len = parseInt(tex.length);
                let cons = parseFloat(tex.unit_consumption);
                tex.req_qty = Math.ceil((gQty * cons) / len);
                tex.booking_qty = tex.req_qty;
            },
            seletedDetailsOk(){
                $('.close').click();
            },
            singleDetailChange(){
                console.log('hi')
            }
        },
        mounted(){
            this.fields.shipment_date = this.attributes.date;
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
    .tree,
    .tree ul {
      margin:0 0 0 1em; 
      padding:0;
      list-style:none;
      color:#369;
      position:relative;
    }

    .tree ul {margin-left:.5em}

    .tree:before,
    .tree ul:before {
      content:"";
      display:block;
      width:0;
      position:absolute;
      top:0;
      bottom:0;
      left:0;
      border-left:1px solid;
    }

    .tree li {
      margin:0;
      padding:0 1.5em; 
      line-height:2em; 
      font-weight:bold;
      position:relative;
    }

    .tree li:before {
      content:"";
      display:block;
      width:10px; 
      height:0;
      border-top:1px solid;
      margin-top:-1px;
      position:absolute;
      top:1em; 
      left:0;
    }

    .tree li:last-child:before {
      background:white;
      height:auto;
      top:1em; 
      bottom:0;
    }
</style>

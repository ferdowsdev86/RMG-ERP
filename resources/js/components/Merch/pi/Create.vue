<template>
    <div>
        <div class="section-content">
            <div class="panel">
                <div class="panel-body">
                    <ul class="nav nav-tabs" id="myTab-1" role="tablist">
                      <li class="nav-item">
                         <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Booking Number</a>
                      </li>
                      <li class="nav-item">
                         <a class="nav-link" id="filter-tab" data-toggle="tab" href="#filter" role="tab" aria-controls="filter" aria-selected="false">Advance Filter</a>
                      </li>
                   </ul>
                   <div class="tab-content" id="myTabContent-2">
                      <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                         <div class="row">
                            <div class="offset-3 col-4">
                                <div class="form-group has-float-label has-required select-search-group">
                                    <input type="text" class="form-control" id="booking-no" v-model="fields.booking_no" placeholder="Search Booking Number" v-on:keyup.enter="bookingSearch" autocomplete="off" />
                                    <label  for="booking-no"> Booking No </label>
                                </div>
                            </div>
                            <div class="col-2">
                                <button type="button" class="btn btn-outline-success btn-md" @click="bookingSearch()"><i class="fa fa-search"></i> Search</button>
                            </div>
                        </div>
                      </div>
                      <div class="tab-pane fade" id="filter" role="tabpanel" aria-labelledby="filter-tab">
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
                            <div class='col-sm-3 pr0'>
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
                            <div class="col-2">
                                <button type="button" class="btn btn-outline-success btn-md" @click="bookingFilter()"><i class="fa fa-search"></i> Search</button>
                            </div>
                        </div>
                      </div>
                   </div>
                </div>
            </div>
        </div>
        <!-- load modal -->
        <div class="modal right fade" id="right_modal_common" tabindex="-1" role="dialog" aria-labelledby="right_modal_common">
          <div class="modal-dialog modal-lg right-modal-width" role="document" >
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report">
                      <i class="las la-chevron-left"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Choose Booking Item </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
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
                                                <th> &nbsp; </th>
                                                <th class="vertical-align">Order No </th>
                                                <th class="vertical-align">Season </th>
                                                <th class="vertical-align">Item Description </th>
                                                <th class="vertical-align">Supplier</th>
                                                <th class="vertical-align">Article</th>
                                                <th class="vertical-align">Color</th>
                                                <th class="vertical-align">Unit Consumption</th>
                                                <th class="vertical-align">UOM</th>
                                                <th class="vertical-align">Size</th>
                                                <th class="vertical-align">Currency</th>
                                                <th class="vertical-align">Unit Price</th>
                                                <th class="vertical-align">Booking Qty</th>
                                            </tr>
                                        </thead>

                                        <tbody class="xyz-body" v-for="(itemBoms, booking_no) in chooseItem">
                                            <tr class="active">
                                                <td colspan="13">
                                                    <h4 class="capitalize" style="line-height: 21px;">
                                                        <!-- <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                          <input type="checkbox" class="custom-control-input" :id="'book-'+booking_no" :value="booking_no" >
                                                          <label class="custom-control-label field-data" :for="'book-'+booking_no" > &nbsp; &nbsp; &nbsp; &nbsp; {{ booking_no }}</label>
                                                       </div> -->
                                                       {{ booking_no }}
                                                    </h4>
                                                </td>
                                            </tr>
                                            <tr v-for="(item, f) in itemBoms" :key="f" class="">
                                                <td class="">
                                                    <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                      <input type="checkbox" class="custom-control-input" :id="'item-'+item.id" v-model="selectedItems" :value="item">
                                                      <label class="custom-control-label" :for="'item-'+item.id"></label>
                                                   </div>
                                                </td>
                                                <td> {{ item.order_code }} </td>
                                                <td> {{ item.season_name }} </td>
                                                <td>
                                                    {{ item.item_name }}
                                                    <br>
                                                    {{ item .item_description }}
                                                </td>
                                                <td> {{ item.supplier_name }} </td>
                                                <td> {{ item.article_name }}</td>
                                                <td> {{ item.color_name }}</td>
                                                <td> {{ item.unit_consumption }}</td>
                                                <td> {{ item.uom }}</td>
                                                <td>
                                                    {{ item.tex_count }} - <br>
                                                    {{ item.size }}
                                                </td>
                                                <td> {{ item.currency }}</td>
                                                <td> {{ item.precost_unit_price }}</td>
                                                <td> {{ item.booking_qty }}</td>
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
        <div class="load-costing">
            <div class="page-content content-show table-section-content">
                <div class="panel panel-info border-panel">
                    <div class="panel-heading">PI Details</div>
                    <div class="panel-body">
                        <div class="panel panel-info border-panel">
                            <div class="panel-body">
                                <div class='row'>
                                    <div class='col-xs-12 col-sm-2'>
                                        <div class="form-group has-float-label has-required">
                                            <input type="text" class="form-control" id="pi-no" placeholder="Enter PI Number..." v-model="inputs.pi_no" required autocomplete="off">
                                            <label for="pi-no">PI No.</label>
                                        </div>
                                    </div>
                                    <div class='col-xs-12 col-sm-2'>
                                        <div class="form-group has-float-label has-required">
                                            <input type="date" class="form-control" id="piDate" placeholder="PI Date" v-model="inputs.pi_date" required>
                                            <label for="piDate">PI Date</label>
                                        </div>
                                    </div>
                                    <div class='col-sm-2'>
                                        <div class="form-group has-float-label has-required">
                                            <v-select v-model="inputs.pi_category" :options="pi_categories" placeholder="Choose PI Category..." id="pi-category">
                                            </v-select>
                                            <label for="pi-category">PI Category </label>
                                        </div>
                                    </div>
                                    <div class='col-sm-2'>
                                        <div class="form-group has-float-label has-required">
                                            <v-select v-model="inputs.ship_mode" :options="attributes.ship_mode" label="shipping_mode_name" :reduce="shipping_mode_name=>shipping_mode_name.id" placeholder="Choose shipping mode..." id="ship-mode">
                                                <template slot="option.id" slot-scope="option">
                                                  <div style="display: flex; align-items: baseline">
                                                    <p>{{ option.shipping_mode_name }}</p>
                                                  </div>
                                                </template>
                                            </v-select>
                                            <label for="ship-mode">Ship Mode </label>
                                        </div>
                                    </div>

                                    <div class='col-xs-12 col-sm-2'>
                                        <div class="form-group has-float-label">
                                            <input type="file" class="form-control" id="pi-file" placeholder="PI file" @change="fileChange">
                                            <label for="pi-file">PI Upload</label>
                                        </div>
                                    </div>
                                    <div class='col-xs-12 col-sm-2'>
                                        <div class="form-group has-float-label">
                                            <input type="text" class="form-control" id="hs_code" v-model="inputs.hs_code">
                                            <label for="hs_code">HS Code</label>
                                        </div>
                                    </div>

                                    <div class='col-xs-12 col-sm-2'>
                                        <div class="form-group has-float-label mb-0">
                                            <input type="text" class="form-control" id="unit_name" v-model="getdata.booking.unit_name" readonly>
                                            <label for="unit_name">Unit</label>
                                        </div>
                                    </div>
                                    <div class='col-xs-12 col-sm-2'>
                                        <div class="form-group has-float-label mb-0">
                                            <input type="text" class="form-control" id="buyer_name" v-model="getdata.booking.buyer_name" readonly>
                                            <label for="buyer_name">Buyer</label>
                                        </div>
                                    </div>
                                    <div class='col-xs-12 col-sm-2'>
                                        <div class="form-group has-float-label mb-0">
                                            <input type="text" class="form-control" id="supplier_name" v-model="getdata.booking.supplier_name" readonly>
                                            <label for="supplier_name">Supplier</label>
                                        </div>
                                    </div>
                                    <div class='col-xs-12 col-sm-2'>
                                        <div class="form-group has-float-label mb-0">
                                            <input type="text" class="form-control" id="order_code" v-model="getdata.order_code" readonly>
                                            <label for="order_code">Order No.</label>
                                        </div>
                                    </div>
                                    <div class='col-xs-12 col-sm-2'>
                                        <div class="form-group has-float-label mb-0">
                                            <input type="text" class="form-control" id="item_name" v-model="getdata.item_name" readonly>
                                            <label for="item_name">Item</label>
                                        </div>
                                    </div>
                                    <div class='col-xs-12 col-sm-2'>
                                        <div class="form-group has-float-label mb-0">
                                            <input type="text" class="form-control" id="article_name" v-model="getdata.article_name" readonly>
                                            <label for="article_name">Article</label>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>



                        <div class="item_section fixed_making">
                            <table class="table table-bordered table-hover table-sm  table-fixed table-head table-quick" v-if="getdata.item_name == 'Zipper' || getdata.item_name == 'Hidden Zipper'">
                                <thead>
                                    <tr class="text-center active">
                                        <th class="vertical-align">Tape Color</th>
                                        <th class="vertical-align">Size</th>
                                        <th class="vertical-align">Measurements</th>
                                        <th class="vertical-align">Teeth Color</th>
                                        <th class="vertical-align">Puller Color</th>
                                        <th class="vertical-align">Unit Consumption</th>
                                        <th class="vertical-align">Currency</th>
                                        <th class="vertical-align" style="width:80px;">PI Unit Price</th>
                                        <th class="vertical-align" style="width:80px;">PI Qty</th>
                                        <th class="vertical-align" style="width:80px;">PI Value</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="getdata.booking_details.length">
                                        <template v-for="(d, i) in getdata.booking_details">
                                            <tr :key="i">
                                                <td colspan="10" class="sticky-heading" style="vertical-align: top !important;background:#eff7f8;">
                                                    <span v-if="getdata.booking.buyer_id === '68'">{{ d.name }} | {{ d.pc_nine }}</span>
                                                    <span v-else>{{ d.name }}</span>
                                                </td>
                                            </tr>
                                            <template v-for="(t, j) in d.tape">
                                                <template v-for="(s, k) in t.sizes">
                                                    <tr :key="i+'_'+j+'_'+k">
                                                        <td v-if="k == 0" :rowspan="t.total_size">{{t.name}}</td>
                                                        <td class="text-center">{{s.size_name}}</td>
                                                        <td class="text-center">{{s.size_length}}</td>
                                                        <td>{{s.teeth_color}}</td>
                                                        <td>{{s.puller_color}}</td>
                                                        <td class="text-center">{{s.unit_consumption}}</td>
                                                        <td class="text-center">{{getdata.item_currency}}</td>
                                                        <td :class="s.booking_price ? 'table-warning' : 'table-danger'">
                                                            <input type="text" v-model="s.booking_price" @input="calculateRowValue(s)" :id="`booking_price_${i}_${j}_${k}`" class="form-control text-right bg-white" style="width:80px;">
                                                        </td>
                                                        <td :class="s.booking_qty ? 'table-warning' : 'table-danger'">
                                                            <input type="text" v-model="s.booking_qty" @input="calculateRowValue(s)"  :id="`booking_qty_${i}_${j}_${k}`" class="form-control text-center bg-white" style="width:80px;">
                                                        </td>
                                                        <td class="text-right">
                                                           {{ parseFloat(s.booking_value).toFixed(4) }}
                                                        </td>
                                                    </tr>
                                                </template>
                                            </template>
                                        </template>
                                        <tr>
                                            <td colspan="7" class="tsticky-bottom"><b>Total</b></td>
                                            <td class="text-right tsticky-bottom">
                                                {{inputs.pi_per_unit_price}}
                                            </td>
                                            <td class="text-center tsticky-bottom">
                                                {{inputs.total_pi_qty}}
                                            </td>
                                            <td class="text-right tsticky-bottom">
                                                 {{inputs.total_pi_value}}
                                            </td>
                                        </tr>
                                    </template>
                                    <tr v-show="!this.getdata.booking_details.length">
                                        <td colspan="10">No Data Found</td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table table-bordered table-hover table-sm" v-else-if="getdata.item_name == 'Thread'">

                            </table>
                            <table class="table table-bordered table-hover table-fixed table-head table-quick" id="itemList" v-else>
                                <thead>
                                    <tr class="text-center active">
                                        <th width="70" class="vertical-align">Booking Ref</th>
                                        <th width="110" class="vertical-align">Item Description </th>
                                        <th width="70" class="vertical-align">Supplier</th>
                                        <th width="70" class="vertical-align">Article</th>
                                        <th width="70" class="vertical-align">Color</th>
                                        <th width="80" class="vertical-align">Unit Consumption</th>
                                        <th width="80" class="vertical-align">UOM</th>
                                        <th width="80" class="vertical-align">Size</th>
                                        <th width="80" class="vertical-align">Currency</th>
                                        <th width="80" class="vertical-align">Unit Price</th>
                                        <!-- <th width="80" class="vertical-align">Booking Qty</th> -->
                                        <th width="80" class="vertical-align">PI Qty</th>
                                        <th width="80" class="vertical-align">PI Unit Price</th>
                                        <th width="80" class="vertical-align">PI Value</th>
                                    </tr>
                                </thead>
                                <tbody v-if="dataLoading">
                                    <tr>
                                        <td colspan="13"><h4 class="text-center">Loading...</h4></td>
                                    </tr>
                                </tbody>
                                <tbody v-else class="xyz-body" v-for="(itemBoms, category) in getdata.details">
                                    <tr class="active">
                                        <td colspan="13"><h4 class="capitalize">{{ category }}</h4></td>
                                    </tr>
                                    <tr v-for="(item, f) in itemBoms" :key="f" class="">
                                        <td> {{ item.mr_booking_id }} </td>
                                        <td>
                                            {{ item.item_name }}
                                            <br>
                                            {{ item .item_description }}
                                        </td>
                                        <td> {{ item.supplier_name }} </td>
                                        <td> {{ item.article_name }}</td>
                                        <td> {{ item.color_name }}</td>
                                        <td> {{ item.unit_consumption }}</td>
                                        <td> {{ item.uom }}</td>
                                        <td>
                                            {{ item.tex_count }} - <br>
                                            {{ item.size }}
                                        </td>
                                        <td> {{ item.currency }}</td>
                                        <td> {{ item.booking_unit_price }}</td>
                                        <td><input type="number" class="form-control" v-model="item.pi_qty"  @input="changeQty(category, f)"></td>
                                        <td><input type="number" class="form-control" v-model="item.pi_price"  @input="changePrice(category, f)"></td>
                                        <td>
                                            <!-- <p v-html="pivalue(item.pi_qty, item.pi_price)"></p> -->
                                            <p>{{ item.pi_value }}</p>
                                        </td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>
                        <div class="panel panel-info border-panel">
                            <div class="panel-body">
                                <div class='row'>
                                    <div class='col-xs-12 col-sm-8 pr0'>
                                        <div class="form-group has-float-label mb-0">
                                            <textarea v-model="inputs.remarks" id="remarks" class="form-control" rows="2"></textarea>
                                            <label for="remarks">Remarks</label>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-2"></div>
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

    </div>
</template>
<script>
    import moment from 'moment'
    // import Report from './Report';

    export default {
        name: "PI-Create",
        data() {
            return {
                url: window.location.origin,
                dataLoading: false,
                itemLoading: false,
                attachments:null,
                fields: {
                    unit_id: '',
                    buyer_id: '',
                    supplier_id: '',
                    booking_no:''
                },
                inputs: {
                    pi_no: '',
                    ship_mode: '2',
                    pi_date: '',
                    pi_category: 'Foreign',
                    hs_code:'',
                    // remarks: '',
                    total_pi_qty: 0,
                    total_pi_value: 0,
                    pi_per_unit_price: 0,
                },
                getdata:{
                    booking: {},
                    details: {},
                    item_name:"",
                    item_currency:"",
                    booking_details:{},
                },
                chooseItem: {},
                selectedItems:[],
                pi_categories: ['Foreign', 'Local'],
                errors: {},
                items:['Zipper','Hidden Zipper','Thread']
            }
        },
        props:['attributes'],
        created() {
            this.fields.booking_no = this.attributes.booking_no;
            this.bookingSearch();
        },
        methods:{
            bookingSearch(){
                if(this.fields.booking_no.length > 0){
                    this.dataLoading = true;
                    axios.get(this.url+'/merch/booking-place-info', {
                        params: {
                            type: 'no',
                            booking_no: this.fields.booking_no
                        }
                    })
                    .then(response => {
                        if(response.data.type === 'success'){
                            if(response.data.booking === '' || response.data.booking === null){
                                $.notify('No booking found!', 'error');
                                this.getdata.booking = '';
                                this.getdata.details = '';
                            }else{
                                this.getdata.booking = response.data.booking;
                                this.fields.unit_id = parseInt(this.getdata.booking.unit_id);
                                this.fields.buyer_id = this.getdata.booking.mr_buyer_b_id;
                                this.fields.supplier_id = this.getdata.booking.mr_supplier_sup_id;
                                this.getdata.details = response.data.details;
                                this.getdata.item_name = response.data.item_name;
                                this.getdata.item_currency = response.data.item_currency;
                                this.getdata.order_code = response.data.order_code;
                                this.getdata.article_name = response.data.article_name;
                                if(this.items.includes(response.data.item_name))
                                {
                                    this.getdata.booking_details = response.data.booking_details;
                                    if(response.data.item_name == 'Zipper' || response.data.item_name == 'Hidden Zipper')
                                    {
                                        setTimeout(() => {
                                        this.zipperTotalCalculation();
                                        }, 500);

                                    }

                                }else{
                                    setTimeout(() => {
                                        this.totoalCalculate();
                                    }, 500);
                                }

                            }
                        }

                        setTimeout(() => this.dataLoading = false, 500);

                    })
                    .catch(error => {
                        console.log(error)
                        this.errors = true;
                    })
                }
            },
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
                axios.get(this.url+'/merch/booking-place-info', {
                    params: this.fields,
                })
                .then(response => {
                    console.log(response.data.getItems)

                    if(response.data.getItems === '' || response.data.booking === null){
                        $.notify('No booking Item found!', 'error');
                        this.chooseItem = '';
                    }else{
                        this.chooseItem = response.data.getItems;

                    }
                    setTimeout(() => this.itemLoading = false, 500);
                    setTimeout(() => {
                        this.totoalCalculate();
                    }, 500);

                })
                .catch(error => {
                    console.log(error)
                    this.errors = true;
                })
            },
            selectedOk(){
                if(this.selectedItems.length > 0){
                    $('.app-loader').show();
                    axios.post(this.url+'/merch/selected-booking-info', this.selectedItems)
                    .then(response => {
                        $('.app-loader').hide();
                        if(response.data.type === 'success'){
                            this.getdata.booking = '';
                            this.getdata.details = response.data.details;

                            $('.close').click();
                        }else{
                            $.notify(response.data.message, response.data.type);
                        }
                        setTimeout(() => {
                        this.totoalCalculate();
                    }, 500);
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
            calculateRowValue(s)
            {
                if(!isNaN(s.booking_qty) && parseInt(s.booking_qty) < 0)
                {
                    s.booking_qty = 0;
                    $.notify('Quantity must be numeric value and greater than 0','error');
                }
                if(!isNaN(s.booking_price) && parseInt(s.booking_price) < 0)
                {
                    s.booking_price = 0;
                    $.notify('Price must be numeric value and greater than 0','error');
                }

                s.booking_value = parseFloat(parseInt(s.booking_qty) * parseFloat(s.booking_price)).toFixed(4);
                this.zipperTotalCalculation();

            },
            //Start :: Zipper
            changeQty(category, key){
                let qty = this.getdata.details[category][key].pi_qty??0;
                let price = this.getdata.details[category][key].pi_price??0;
                this.getdata.details[category][key].pi_value = parseFloat(qty*price).toFixed(4);
                this.totoalCalculate();
            },
            changePrice(category, key){
                let qty = this.getdata.details[category][key].pi_qty??0;
                let price = this.getdata.details[category][key].pi_price??0;
                this.getdata.details[category][key].pi_value = parseFloat(qty*price).toFixed(4);
                this.totoalCalculate();
            },
            zipperTotalCalculation()
            {
                let total_pi_qty = 0;
                let total_pi_value = 0;
                Object.values(this.getdata.booking_details).forEach((color) => {
                    Object.values(color.tape).forEach((tape) => {
                        Object.values(tape.sizes).forEach((size) => {
                           total_pi_qty += size.booking_qty > 0 ? parseInt(size.booking_qty) : 0;
                           total_pi_value += size.booking_value > 0 ? parseFloat(size.booking_value) : 0;
                        });
                    });
                });

                this.inputs.total_pi_qty = total_pi_qty;
                this.inputs.total_pi_value = parseFloat(total_pi_value).toFixed(4);
                this.inputs.pi_per_unit_price = total_pi_qty > 0 ? parseFloat(total_pi_value/total_pi_qty).toFixed(4) : 0;
            },
            //End :: Zipper
            pivalue: function (qty, price) {
                return parseFloat(qty*price).toFixed(4);
            },
            formSubmit(){
                if(parseFloat(this.inputs.total_pi_qty) > 0){
                    let formData = new FormData();
                    let files = this.attachments;
                    formData.append("files", files);
                    const config = { headers: { "Content-Type": "multipart/form-data" } };
                    this.inputs.pi_details = this.getdata.details;
                    this.inputs.fields = this.fields;
                    this.inputs.item_name = this.getdata.item_name;
                    if(this.items.includes(this.inputs.item_name))
                    {
                        this.inputs.booking_details = this.getdata.booking_details;
                        this.inputs.booking = this.getdata.booking;
                    }

                    formData.append("inputs", JSON.stringify(this.inputs));

                    $('.app-loader').show();
                    axios.post(this.url+'/merch/pi', formData, config)
                    .then(response => {
                        $('.app-loader').hide();
                        if(response.data.type === 'success'){
                            window.location.href = this.url+'/merch/proforma_invoice';
                        }else{
                            $.each(response.data.message, function(index, val) {
                                $.notify(val, response.data.type);
                            });
                        }

                    })
                    .catch(error => {
                        $('.app-loader').hide();
                        $.notify("Something wrong, please try again!", 'error');
                        console.log(error)
                    })
                } else{
                    $.notify('No Items Choose!', 'error');
                }


            },
            fileChange(e){
                this.attachments = e.target.files[0];
                // let selectFiles = e.target.files;
                // if(!selectFiles.length){
                //     return false;
                // }
                // for (let i = 0; i < selectFiles.length; i++) {
                //     this.attachments.push(selectFiles[i]);
                // }

            }
        },
        mounted(){
            this.inputs.pi_date = this.attributes.date;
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
    .sticky-heading {
        position: sticky;
        top: 30px;
        z-index: 9999;
        background: #eff7f8;
    }
    .tsticky-bottom {
        background: #eff7f8;
        position: sticky;
        bottom: 0;
        box-shadow: 0 1px 2px 1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 9999;
    }
</style>

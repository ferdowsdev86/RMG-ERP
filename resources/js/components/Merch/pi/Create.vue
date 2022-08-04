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
                        <table class="table table-bordered table-hover table-fixed table-head table-quick" id="itemList">
                            <thead>
                                <tr class="text-center active">
                                    <th width="110" class="vertical-align">Item Description </th>
                                    <th width="70" class="vertical-align">Supplier</th>
                                    <th width="70" class="vertical-align">Article</th>
                                    <th width="70" class="vertical-align">Color</th>
                                    <th width="80" class="vertical-align">Unit Consumption</th>
                                    <th width="80" class="vertical-align">UOM</th>
                                    <th width="80" class="vertical-align">Size</th>
                                    <th width="80" class="vertical-align">Currency</th>
                                    <th width="80" class="vertical-align">Unit Price</th>
                                    <th width="80" class="vertical-align">Booking Qty</th>
                                    <th></th>
                                </tr>
                            </thead>
                            
                            <tbody class="xyz-body">
                                
                                <tr v-for="(item, f) in chooseItem" :key="f" class="">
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
                                    <td> {{ item.pi_qty }}</td>
                                    <td></td>
                                </tr>
                                
                            </tbody>
                        </table>
                    </div>  
                  </div>
                </div>
              </div>
              <div class="modal-footer">
                  <div class="inner_buttons">
                    <button class=" btn btn-sm btn-outline-success confirm-disbursed" id="modal_data" type="submit" tabindex="0">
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
                                    <div class='col-xs-12 col-sm-3'>
                                        <div class="form-group has-float-label has-required mb-0">
                                            <input type="text" class="form-control" id="pi-no" placeholder="Enter PI Number..." v-model="inputs.pi_no" required>
                                            <label for="pi-no">PI No.</label>
                                        </div>
                                    </div>
                                    <div class='col-xs-12 col-sm-2'>
                                        <div class="form-group has-float-label has-required mb-0">
                                            <input type="date" class="form-control" id="piDate" placeholder="PI Date" v-model="inputs.pi_date" required>
                                            <label for="piDate">PI Date</label>
                                        </div>
                                    </div>
                                    <div class='col-sm-2 pr0'>
                                        <div class="form-group has-float-label has-required mb-0">
                                            <v-select v-model="inputs.pi_category" :options="pi_categories" placeholder="Choose PI Category..." id="pi-category">
                                            </v-select>
                                            <label for="pi-category">PI Category </label>
                                        </div>
                                    </div>
                                    <div class='col-sm-2 pr0'>
                                        <div class="form-group has-float-label has-required mb-0">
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
                                    
                                    <div class='col-xs-12 col-sm-3 pl-0'>
                                        <div class="form-group has-float-label mb-0">
                                            <input type="file" class="form-control" id="pi-file" placeholder="PI file" multiple>
                                            <label for="pi-file">PI Upload</label>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div> 

                        <div class="item_section fixed_making">
                            <table class="table table-bordered table-hover table-fixed table-head table-quick" id="itemList">
                                <thead>
                                    <tr class="text-center active">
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
                                        <td colspan="12"><h4 class="text-center">Loading...</h4></td>
                                    </tr>
                                </tbody>
                                <tbody v-else class="xyz-body" v-for="(itemBoms, category) in getdata.details">
                                    <tr class="active">
                                        <td colspan="12"><h4 class="capitalize">{{ category }}</h4></td>
                                    </tr>
                                    <tr v-for="(item, f) in itemBoms" :key="f" class="">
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
                                        <td> {{ item.pi_qty }}</td>
                                        <td><input type="number" class="form-control" v-model="item.pi_price" min="0" @input="unitPrice()"></td>
                                        <td><p v-html="pivalue(item.pi_qty, item.pi_price)"></p></td>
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
                                    <div class="col-xs-12 col-sm-2"></div>
                                    <div class='col-xs-12 col-sm-2 pr0'>
                                        
                                        <div class="submit-invoice invoice-save-btn pull-right">
                                            <button type="button" class="btn btn-outline-success"> <i class="fa fa-save"></i> Save</button> 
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
                fields: {
                    unit_id: '',
                    buyer_id: '',
                    supplier_id: ''
                },
                inputs: {
                    ship_mode: '2',
                    pi_date: '',
                    pi_category: 'Foreign',
                },
                getdata:{
                    booking: {},
                    details: {}
                },
                chooseItem: [],
                pi_categories: ['Foreign', 'Local'],
                errors: {},
            }
        },
        props:['attributes'],
        created() {
            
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
                            this.getdata.booking = response.data.booking;
                            this.getdata.details = response.data.details;
                        }
                        if(response.data.booking === '' || response.data.booking === null){
                            $.notify('No booking found!', 'error');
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
                
                console.log(this.fields);
            },
            filterBookSearch(){
                this.itemLoading = true;
                axios.get(this.url+'/merch/booking-place-info', {
                    params: {
                        type: 'filter',
                        data: this.fields
                    }
                })
                .then(response => {
                    console.log(response.data)
                    // if(response.data.type === 'success'){
                    //     this.getdata.booking = response.data.booking;
                    //     this.getdata.details = response.data.details;
                    // }
                    // if(response.data.booking === '' || response.data.booking === null){
                    //     $.notify('No booking found!', 'error');
                    // }
                    // setTimeout(() => this.dataLoading = false, 500);
                    
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true;
                })
            },
            // bookingCheck(type){
            //     axios.get(this.url+'/merch/booking-place-info', {
            //         params: {
            //             type: type,
            //             data: this.fields
            //         }
            //     })
            //     .then(response => {
            //         if(response.data.type === 'success'){
            //             this.getdata.booking = response.data.booking;
            //             this.getdata.details = response.data.details;
            //         }
            //         if(response.data.booking === '' || response.data.booking === null){
            //             $.notify('No booking found!', 'error');
            //         }
            //         setTimeout(() => this.dataLoading = false, 500);
                    
            //     })
            //     .catch(error => {
            //         console.log(error)
            //         this.errors = true;
            //     })
            // },
            pivalue: function (qty, price) {
                return parseFloat(qty*price).toFixed(4);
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
</style>

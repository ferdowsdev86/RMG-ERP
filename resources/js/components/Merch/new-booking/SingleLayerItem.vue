<template>
    <div class="card mb-5 booking-card border-dashed" :style="{ zIndex: Number(999) - Number(index) }">
        <!-- Header Row -->
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap border-bottom-dashed">
            <div class="d-flex align-items-center flex-wrap">
                <!-- Chevron -->
                <button type="button" class="btn btn-xs mr-2" style="padding: 3px 5px !important;"
                    @click="bookingItem.expand = !bookingItem.expand"
                    :class="bookingItem.expand ? 'btn-outline-danger' : 'btn-outline-success'">
                    <i :class="bookingItem.expand ? 'fa fa-chevron-up' : 'fa fa-chevron-down'"></i>
                </button>

                <!-- Summary Info -->
                <div class="summary-info d-flex flex-wrap align-items-center">
                    <span class="font-weight-bold mr-3">Item:</span>
                    <span class="mr-4 ">{{ bookingItem.item || '-' }}</span>

                    <span class="font-weight-bold mr-3">Order:</span>
                    <span class="mr-4 ">{{ bookingItem.order_code || '-' }}</span>

                    <span class="font-weight-bold mr-3">Style:</span>
                    <span class="mr-4 style_text" :title="bookingItem.stl_no || '-'">{{ bookingItem.stl_no || '-' }}</span>

                    <span class="font-weight-bold mr-3">Costing UOM:</span>
                    <span class="mr-4 ">{{ bookingItem.costing_uom || '-' }}</span>

                    <span class="font-weight-bold mr-3">Prev. Booking Value:</span>
                    <span class="mr-4 ">{{ bookingItem.booked_value || '0.00' }}</span>

                    <span class="font-weight-bold mr-3">Remaining Booking Value:</span>
                    <span :class="Number(bookingItem.remaining_value) === 0 ? 'text-danger' : 0">{{ bookingItem.remaining_value || '0.00' }}</span>
                </div>
            </div>

            <div>
              <b>Global Fields</b>
              <div class="pill-toggle mr-3" @click="global_fields = !global_fields">
                <span :class="{ active: !global_fields }">OFF</span>
                <span :class="{ active: global_fields }">ON</span>
              </div>
              <!-- Delete Icon -->
              <button type="button" class="btn btn-xs btn-outline-danger ml-auto" style="padding: 3px 5px !important;"
                  @click="$emit('delete', bookingItem)">
                  <i class="fa fa-trash"></i>
              </button>
            </div>
        </div>
        <transition name="fade">
            <div v-show="bookingItem.expand" class="card-body pt-3 pb-2">
                <div class="form-row">
                    <!-- Booking UOM -->
                    <div class="form-group col-md-2 col-12 has-float-label mb-3 has-required">
                        <v-select v-model="bookingItem.uom" :options="Object.values($parent.uoms)" label="name"
                            :reduce="uom => Number(uom.id)" @input="bookingItem.change_status = true" placeholder="Choose UOM..." id="uom"></v-select>
                        <label for="uom">Booking UOM</label>
                    </div>

                    <!-- Article/Width -->
                    <div v-if="!['fabric','pocketing','interlining'].includes(bookingItem.ref_item)" class="form-group col-md-3 col-12 has-float-label mb-3">
                        <v-select v-model="bookingItem.mr_article_id" :options="Object.values($parent.articles)"
                            label="name" :reduce="art => Number(art.id)" @input="bookingItem.change_status = true" placeholder="Choose Article..." id="mr_article_id">
                        </v-select>
                        <label for="mr_article_id">Article</label>
                    </div>
                    <div v-else class="col-md-3 col-12 mb-0">
                        <!-- <input readonly type="text" :value="bookingItem.size" class="form-control" id="width">
                        <label for="width">Width</label> -->
                        <span>Width: <b>{{ bookingItem.size }}</b>, <br> CAD Consumption: <b>{{ bookingItem.cad_consumption }}</b></span>
                    </div>

                    <!-- Remarks -->
                    <div class="form-group col-md-3 col-12 has-float-label mb-3">
                        <input type="text" v-model="bookingItem.remarks" @input="bookingItem.change_status = true" class="form-control" id="remarks"
                            placeholder="Enter Remarks...">
                        <label for="remarks">Remarks</label>
                    </div>
                    <div class='col-xs-12 col-sm-1 pr-0' v-if="['fabric'].includes(bookingItem.ref_item)">
                        <a @click="$emit('open-stock', bookingItem)" data-toggle="tooltip" data-placement="top" title="" data-original-title="Check Stock" class="btn view no-padding"><i class="las la-warehouse"></i></a>
                    </div>

                    <!-- Upload Button -->
                   <div class="form-group col-md-2 col-12 mb-3 d-flex justify-content-center align-items-center text-md-right" v-if="!$parent.fields.hasOwnProperty('pi_no')">
                        <button type="button" class="btn btn-outline-primary btn-sm" @click="$emit('open-upload', bookingItem)" title="Upload File">
                            <i class="fa fa-cloud-upload"></i>
                        </button>
                        <span class="ml-2">{{ bookingItem.uploadedFiles ? bookingItem.uploadedFiles.length : 0 }} file(s) uploaded</span>
                    </div>

                </div>
                <div class="col-md-12" v-if="error_msg.length">
                  <ol class="pl-4">
                    <li v-for="(msg,i) in error_msg" class="text-danger font-weight-bold"> {{ msg }}</li>
                  </ol>
                </div>
                <div class="col-md-12 my-scroll px-0 pb-2">
                  <table class="table table-sm table-bordered w-100">
                    <thead class="text-center">
                        <tr class="bg-primary">
                            <th v-for="(column_name,column_key) in bookingItem.columns" :key="column_key">{{ column_name }}</th>
                            <th v-if="['fabric','pocketing','interlining'].includes(bookingItem.ref_item)">Article</th>
                            <th>Garments Qty</th>
                            <th>Unit Consumption</th>
                            <th class="text-capitalize">Unit Price ({{ bookingItem.uom ? $parent.uoms[bookingItem.uom].short_name : 'Pc' }})</th>
                            <th class="text-capitalize">
                                <p class="nowrap">Total Price </p>
                                <p>({{ bookingItem.uom ? $parent.uoms[bookingItem.uom].short_name : 'Pc' }})</p>
                            </th>
                            <!-- <th>Price Variation</th> -->
                            <th>Extra (%)</th>
                            <th class="text-capitalize">Required Qty ({{ bookingItem.uom ? $parent.uoms[bookingItem.uom].short_name : 'Pc' }})</th>
                            <th class="text-capitalize">Booked Qty ({{ bookingItem.uom ? $parent.uoms[bookingItem.uom].short_name : 'Pc' }})</th>
                            <th class="text-capitalize">Adjustment Stock</th>
                            <th class="text-capitalize">Booking Qty ({{ bookingItem.uom ? $parent.uoms[bookingItem.uom].short_name : 'Pc' }})</th>
                            <th>Booking Value ({{ $parent.fields.currency_id ? $parent.currencies[$parent.fields.currency_id].currency_symbol : '$' }})</th>
                        </tr>
                        <tr class="text-primary font-weight-bold">
                            <th :colspan="Object.values(bookingItem.columns).length"></th>
                            <th v-if="['fabric','pocketing','interlining'].includes(bookingItem.ref_item)">
                                <b v-if="Number(bookingItem.liability_qty) > 0">Liability Qty: <span class="text-danger">{{ bookingItem.liability_qty }}</span></b>
                            </th>
                            <th>{{ bookingItem.garments_qty }}</th>
                            <th>{{ bookingItem.unit_consumption }}</th>
                            <th>{{ bookingItem.unit_price }}</th>
                            <th>{{ bookingItem.total_price }}</th>
                            <th></th>
                            <th>{{ bookingItem.required_qty }}</th>
                            <th>{{ bookingItem.booked_qty }}</th>
                            <th colspan="2"></th>
                            <th>{{ bookingItem.total_value }}</th>
                        </tr>
                        <tr v-show="global_fields" class="table-success">
                            <th :colspan="Object.values(bookingItem.columns).length">
                               
                            </th>
                            <th v-if="['fabric','pocketing','interlining'].includes(bookingItem.ref_item)"></th>
                            <th> </th>
                            <th>
                              <input type="number" class="form-control form-control-sm text-center font-weight-bold bg-white"
                                v-model.number="global_unit_consumption">
                            </th>
                            <th>
                              <input type="number" class="form-control form-control-sm text-center font-weight-bold bg-white"
                                v-model.number="global_unit_price">
                            </th>
                            <th colspan="2"></th>
                            <th>
                              <input type="number" class="form-control form-control-sm text-center font-weight-bold bg-white"
                                v-model.number="global_percentage">
                            </th>
                            <th colspan="2"></th>
                             <th>
                              <input type="number" class="form-control form-control-sm text-center font-weight-bold bg-white"
                                v-model.number="global_booking_qty">
                            </th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(bk_item,i) in bookingItem.booking_data" class="text-center" :key="i">
                            <template v-for="(column_name,column_key) in bookingItem.columns">
                                <td v-if="['po_id','po_no'].includes(column_key)" :key="`${i}_${column_key}`">{{ bk_item.po_no }}</td>
                                <td v-else-if="['cnt_id','cnt_name'].includes(column_key)" :key="`${i}_${column_key}`">{{ bk_item.cnt_name }}</td>
                                <td v-else-if="['clr_id','clr_name'].includes(column_key)" :key="`${i}_${column_key}`">
                                    <!-- {{ bk_item.color_text }} -->
                                    <template v-if="bookingItem.group_key === 'clr_name' && bookingItem.ref_item !== 'fabric'">
                                        <v-select v-model="bk_item.clr_id" :options="Object.values($parent.colors)"
                                            label="name" :reduce="clr => clr.id" @input="bookingItem.change_status = true" placeholder="Choose Color..." id="clr_id">
                                        </v-select>
                                    </template>
                                    <template v-else>
                                        {{ bk_item.color_text }}
                                    </template>
                                </td>
                                <td v-else-if="['size_id','size_name'].includes(column_key)" :key="`${i}_${column_key}`">{{ bk_item.size_name }}</td>
                                <td v-else-if="['size_length'].includes(column_key)" :key="`${i}_${column_key}`">{{ bk_item.size_length }}</td>
                            </template>
                            <td v-if="['fabric','pocketing','interlining'].includes(bookingItem.ref_item)">
                                <v-select v-model="bk_item.mr_article_id" :options="Object.values($parent.articles)"
                                    label="name" :reduce="art => Number(art.id)" @input="onChangeArticle(bk_item), bookingItem.change_status = true" placeholder="Choose Article...">
                                </v-select>       
                            </td>
                            <td>
                                <!-- <template v-if="(bookingItem.group_key === 'none' || bookingItem.po_exists) && Number(bookingItem.liability_qty) === 0">
                                    {{ bk_item.garments_qty }}
                                </template>
                                <template v-else> -->
                                    <input type="text" v-model="bk_item.garments_qty" :id="`${i}_garments_qty`" @input="calculateRow(bk_item)" class="form-control form-control-sm text-center">
                                <!-- </template> -->
                            </td>
                            <td><input type="text" v-model="bk_item.unit_consumption" :id="`${i}_unit_consumption`" @input="calculateRow(bk_item)" class="form-control form-control-sm text-center"></td>
                            <td><input type="text" v-model="bk_item.unit_price" :id="`${i}_unit_price`"  @input="calculateRowTotal(bk_item)" class="form-control form-control-sm text-center"></td>
                            <td>{{ bk_item.total_price }}</td>
                            <!-- <td>{{ bk_item.price_variation }}</td> -->
                            <td>
                                  <input type="number" class="form-control form-control-sm text-center"
                                    v-model.number="bk_item.percentage" :id="`${i}_percentage`"  @input="calculateRow(bk_item)">
                                </td>
                            <td class="table-primary">{{ bk_item.required_qty }}</td>
                            <td class="table-danger">{{ bk_item.booked_qty }}</td>
                            <td :class="parseInt(bk_item.adjustment_qty) > 0?'table-success':''">
                                <a v-if="bk_item.adjustment_stock != null" @click="onClickStockDetails(bk_item, i, bookingItem)" data-toggle="tooltip" data-placement="top" title="" data-original-title="Click To Show Stock" class="number fwb">{{ bk_item.adjustment_qty }} / {{ bk_item.adjustment_yds }}</a>
                                
                            </td>
                            <td class="table-warning"><input type="text" v-model="bk_item.booking_qty" :id="`${i}_booking_qty`" @input="calculateRowTotal(bk_item)" class="form-control form-control-sm bg-white text-center"></td>
                            <td class="table-info">{{ bk_item.booking_value }}</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr class="text-center">
                            <th :colspan="['fabric','pocketing','interlining'].includes(bookingItem.ref_item) ? Object.values(bookingItem.columns).length + 1:Object.values(bookingItem.columns).length">Total</th>
                            <th>{{ bookingItem.total_garments_qty }}</th>
                            <th>{{ bookingItem.total_booking_consumption }}</th>
                            <th>{{ bookingItem.total_unit_price }}</th>
                            <th>{{ bookingItem.total_booking_price }}</th>
                            <!-- <th>{{ bookingItem.total_booking_price_variation }}</th> -->
                            <th></th>
                            <th>{{ bookingItem.total_booking_required_qty }}</th>
                            <th>{{ bookingItem.total_booked_qty }}</th>
                            <th>{{ bookingItem.total_adjust_qty }}</th>
                            <th></th>
                            <th>{{ bookingItem.total_booking_value }}</th>
                        </tr>
                    </tfoot>
                </table>
                </div>
            </div>
        </transition>
        <!-- stock details -->
        <div class="modal right fade" id="right_modal_stock" tabindex="-1" role="dialog" aria-labelledby="right_modal_stock" data-backdrop="false">
          <div class="modal-dialog modal-lg right-modal-width" role="document" style="height: 91%; margin-top: 4%; padding-bottom: 3%;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row w-100">
                        <div class="col d-flex">
                            <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report">
                            <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Choose Stock </h5>
                        </div>
                    </div>
                </div>
                <div class="modal-body pb-0" style="padding-top: 0;">
                    <div class="h-min-400">
                        <div class="modal-content-result" id="content-result-common">
                            <div class="item_section quick-bom-table">
                                
                                <table  class="table table-bordered table-hover table-fixed table-head1 table-quick1" id="itemList">
                                    <thead>
                                        <tr class="text-center top-sticky">
                                            <th class="vertical-align">
                                                <input type="text" class="form-control form-control-sm" placeholder="Filter Style" v-model="filters.style">
                                            </th>
                                            <th class="vertical-align">
                                                <input type="text" class="form-control form-control-sm" placeholder="Filter Order" v-model="filters.order">
                                            </th>
                                            <th class="vertical-align">
                                                <select class="form-control form-control-sm"
                                                        v-model="filters.orderType">
                                                    <option value="">All Order Type</option>
                                                    <option value="Bulk">Bulk</option>
                                                    <option value="Sample">Sample</option>
                                                </select>
                                            </th>
                                            <th class="vertical-align" colspan="2">
                                                <input type="text" class="form-control form-control-sm" placeholder="Filter Color" v-model="filters.color">
                                            </th>
                                            <th class="vertical-align" colspan="3">
                                                <button class="btn btn-sm btn-secondary" @click="clearFilters">
                                                    <i class="fa fa-filter"></i>Clear Filter
                                                </button>
                                            </th>
                                        </tr>
                                        <tr class="text-center sec-sticky table-info">
                                            <th width="180" class="vertical-align">Style No</th>
                                            <th width="80" class="vertical-align">Order No</th>
                                            <th width="80" class="vertical-align">Order Type</th>
                                            <th width="150" class="vertical-align">Color</th>
                                            <th width="150" class="vertical-align">Article</th>
                                            <th width="50" class="vertical-align nowrap">Total Yds</th>
                                            <th width="40" class="vertical-align">&nbsp; </th>
                                            <th width="50" class="vertical-align">Yds</th>
                                        </tr>

                                    </thead>

                                    <tbody class="xyz-body">
                                        <tr v-for="(item,ik) in filteredStocks">
                                            <td>{{ item.stl_no }}</td>
                                            <td>{{ item.order_code }}</td>
                                            <td>{{ item.order_type }}</td>
                                            <td>{{ item.clr_name }}</td>
                                            <td>{{ item.art_name }}</td>
                                            <td>{{ item.total_yds }}</td>
                                            <td>
                                                <input type="checkbox" v-model="item.checked" style="width:20px; height: 20px;" :disabled="isRollDisabled(item)" @change="updateCheckedStatus($event, item, ik)">
                                            </td>
                                            <td>
                                                <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Click To Show Roll Info" @click="onClickRollDetails(item, ik)" class="number fwb">{{ item.qty_yds }}</a>
                                            </td>
                                        </tr>        
                                    </tbody>
                                </table>
                            </div>    
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="bottom:4%;">
                    <div class="inner_buttons">
                        <button class=" btn btn-sm btn-outline-success confirm-disbursed" id="modal_data" type="button" tabindex="0" @click="onClickAdjustmentModal">
                        <i class="las la-check"></i> Done
                        </button>
                        <a class=" prev_btn btn btn-outline-danger btn-sm" data-toggle="tooltip" data-dismiss="modal"><i class="las la-times"></i> Cancel </a>

                    </div>
                </div>
            </div>
          </div>
        </div>
        <!-- roll details -->
        <div class="modal fade apps-modal apps-data-modal" id="sizeQtyModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto;left:5%;width: 55%; border-radius: 10px;min-height: 300px;border:1px solid #ccc; box-shadow: 1px 1px 0px 0px #ccc;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area p-4">
                        <h4 class="font-weight-bold text-center"> Roll Info</h4>
                        <hr>
                        <div class="item_section row">
                            <div class='col quick-bom-table table-custom-scrollbar' id="po-list-section">
                                <template>
                                    <table class="table table-bordered table-hover table-fixed modal-table" id="itemList">
                                        <thead>
                                            <tr>
                                                <th>
                                                    <!-- <input type="checkbox" v-model="roll_info.checked" style="width:20px; height: 20px;" @change="onChangeCheckAll()"> -->
                                                </th>
                                                <th>Roll</th>
                                                <th>Color</th>
                                                <th>Article</th>
                                                <th>Qty</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="roll in roll_info.data">
                                                <td>
                                                    <input type="checkbox" v-model="roll.checked" :id="'checkbox_'+roll.roll" style="width:20px; height: 20px;" :disabled="isRollDisabledRoll(roll)" @change="onChangeCheckRoll()">
                                                </td>
                                                <td>{{ roll.roll }}</td>
                                                <td>{{ roll_info.clr_name }}</td>
                                                <td>{{ roll_info.article_name }}</td>
                                                <td>{{ roll.qty }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </template>
                                
                            </div>
                        </div> 
                        <hr>
                        <div class="row">
                            <div class="col">
                                <div class="info-box1 has-float-text">
                                    <a class="number">{{ roll_info.total_yds }}</a>
                                    <p>Total Yds</p>
                                </div>
                            </div>
                            <div class="col pl-0">
                                <div class="submit-invoice invoice-save-btn pull-right">
                                    <button type="button" class="btn btn-outline-success" @click="okModalRoll"> <i class="fa fa-check"></i> OK &nbsp; </button> 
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
    name: "SingleLayerItem",
    props: {
        item: {
            type: Object,
            required: true
        },
        index: {
            type: Number,
            required: true
        }
    },
    data() {
        return {
            url: window.location.origin,
            bookingItem: this.item,
            showUploadModal: false,
            global_fields: false,
            global_percentage: null,
            global_unit_consumption: null,
            global_unit_price: null,
            global_booking_qty: null,
            error_msg:[],
            select_item: '',
            select_article: '',
            stock_details:{},
            order_details:{
                key:'',
                data:[]
            },
            roll_info:{
                key: '',
                checked: false,
                clr_name: '',
                article_name: '',
                data:[],
                total_yds: 0,
            },
            filters:{
                style:'',
                order:'',
                orderType:'',
                color:''
            },
            used_rolls: {}
        }
    },
    watch: {
        bookingItem: {
            deep: true,
            handler(newVal) {
                if (!this.bookingItem.change_status) {
                    this.bookingItem.change_status = true;
                }
                this.$emit('update:item', newVal); // updates parent instantly
            }
        },
         global_percentage(val) {

            this.bookingItem.booking_data.forEach(item => {
                item.percentage = val;
                this.calculateRow(item);
            });
        },

        global_unit_consumption(val) {

            this.bookingItem.booking_data.forEach(item => {
                item.unit_consumption = val;
                this.calculateRow(item);
            });
        },

        global_unit_price(val) {

            this.bookingItem.booking_data.forEach(item => {
                item.unit_price = val;
                this.calculateRowTotal(item);
            });
        },

        global_booking_qty(val) {

            this.bookingItem.booking_data.forEach(item => {
                item.booking_qty = val;
                this.calculateRowTotal(item);
            });
        }
    },
    computed:{
        filteredStocks(){
            if(!this.stock_details?.adjustment_stock){
                return [];
            }
            return this.stock_details.adjustment_stock.filter(item => {
                return (
                    (!this.filters.style || item.stl_no?.toLowerCase().includes(this.filters.style.toLowerCase())) &&
                    (!this.filters.order || item.order_code?.toLowerCase().includes(this.filters.order.toLowerCase())) &&
                    (!this.filters.orderType || item.order_type == this.filters.orderType) &&
                    (!this.filters.color || item.clr_name?.toLowerCase().includes(this.filters.color.toLowerCase()))
                );
            });
        }
    },
    created() {

    },
    methods: {
        okModalRoll(){
            $('#sizeQtyModal').modal('hide');
        },
        onClickAdjustmentModal(){
            // console.log(this.stock_details)
            let total = 0;
            $.each(this.stock_details?.adjustment_stock, function(index, val){
                if(parseFloat(val.qty_yds) > 0){
                    total += parseFloat(val.qty_yds);
                }
            });
            this.stock_details.adjustment_yds = total;

            this.calculateRow(this.stock_details)
            $('#right_modal_stock').modal('hide');
        },
        onChangeArticle(item){
            $('.app-loader').show();
            axios.get(this.url+'/merch/color-article-wise-stock', {
                params: {
                    art_id: item.mr_article_id,
                    clr_id: item.clr_id,
                    unit_id: this.$parent.fields.unit_id,
                    supplier_id: this.$parent.fields.booking_supplier_id
                },
            })
            .then(response => {
                $('.app-loader').hide();
                // console.log(response.data)
                if(response.data.type === 'success'){
                    item.adjustment_stock = response.data.value.data;
                    item.adjustment_qty = response.data.value.total_yds;
                    
                }else{
                    $.notify(response.data.message, response.data.type);
                    item.adjustment_stock = [];
                    item.adjustment_qty = 0;
                }
                item.adjustment_yds = '-';
                this.calculateRow(item)
            })
            .catch(error => {
                $('.app-loader').hide();
                console.log(error)
            })
        },
        onClickStockDetails(item, k, orderDeta){
            this.stock_details = item;
            this.order_details = {
                'key': k+orderDeta.order_id,
                'data': orderDeta
            };
            this.clearFilters();
            $("#right_modal_stock").modal('show');
        },
        clearFilters(){
            this.filters = {
                style:'',
                order:'',
                orderType:'',
                color:''
            }
        },
        /*onClickRollDetails(itemData, ik){
            // console.log(itemData)
            let checkedAll = false;
            if(itemData.total_yds == itemData.qty_yds){
                checkedAll = true;
            }
            this.roll_info = {
                'key': ik,
                'checked': checkedAll,
                'data': itemData.rolls,
                'clr_name': itemData.clr_name,
                'article_name': itemData.art_name,
                'total_yds': itemData.qty_yds,
            };
            $('#sizeQtyModal').modal('show');
        },*/
        onClickRollDetails(itemData, ik){

            let checkedAll = false;
            if(itemData.total_yds == itemData.qty_yds){
                checkedAll = true;
            }

            this.roll_info = {
                key: ik,
                booking_row: this.order_details.key,
                checked: checkedAll,
                data: Object.values(itemData.rolls) ? itemData.rolls : [],
                clr_name: itemData.clr_name,
                article_name: itemData.art_name,
                total_yds: itemData.qty_yds,
            };

            $('#sizeQtyModal').modal('show');
        },
        
        /*updateCheckedStatus(event, data) {
            // console.log(data)
            let total = 0;
            $.each(data.rolls, function(dKey, item){
                item.checked = event.target.checked;
                if (item.checked) {
                    total += parseFloat(item.qty);
                }
            });
            data.qty_yds = total;
            data.checked = event.target.checked;
        },*/
        updateCheckedStatus(event, data) {

            const currentRow = this.order_details.key;
            let total = 0;

            Object.values(data.rolls).forEach(roll => {

                const rollId = roll.id ?? roll.roll;

                if (event.target.checked) {

                    roll.checked = true;
                    this.$set(this.used_rolls, rollId, currentRow);

                } else {

                    roll.checked = false;

                    if (this.used_rolls[rollId] === currentRow) {
                        this.$delete(this.used_rolls, rollId);
                    }
                }

                if (roll.checked) {
                    total += parseFloat(roll.qty || 0);
                }

            });

            data.qty_yds = parseFloat(total).toFixed(2);
            data.checked = event.target.checked;
        },
        isRollDisabled(item) {

            if (!item.rolls) return false;

            const currentRow = this.order_details.key;

            for (const roll of Object.values(item.rolls)) {

                const rollId = roll.id ?? roll.roll;

                if (
                    this.used_rolls[rollId] !== undefined &&
                    this.used_rolls[rollId] !== currentRow
                ) {
                    return true;
                }

            }

            return false;
        },
        isRollDisabledRoll(roll){

            const rollId = roll.id ?? roll.roll;
            const currentRow = this.roll_info.booking_row;

            // allow if this row already owns the roll
            if (this.used_rolls[rollId] === currentRow) {
                return false;
            }

            // disable if another row owns it
            if (this.used_rolls[rollId] !== undefined) {
                return true;
            }

            return false;
        },
        /*onChangeCheckRoll(){
            let total = 0;
            let count = 0;
            $.each(this.roll_info.data, function(index, val){
                if(val.checked){
                    count += 1;
                    total += parseFloat(val.qty);
                }
            });
            this.stock_details.adjustment_stock[this.roll_info.key].qty_yds = total;
            this.roll_info.total_yds = total;
            if(this.stock_details.adjustment_stock[this.roll_info.key].rolls.length == count){
                this.stock_details.adjustment_stock[this.roll_info.key].checked = true;
            }else{
                this.stock_details.adjustment_stock[this.roll_info.key].checked = false;
            }
        },*/
        onChangeCheckRoll(){

            let total = 0;
            const currentRow = this.roll_info.booking_row;

            Object.values(this.roll_info.data).forEach(val => {

                const rollId = val.id ?? val.roll;

                if(val.checked){
                    total += parseFloat(val.qty || 0);
                    this.$set(this.used_rolls, rollId, currentRow);
                }else{
                    if(this.used_rolls[rollId] === currentRow){
                        this.$delete(this.used_rolls, rollId);
                    }
                }

            });

            this.stock_details.adjustment_stock[this.roll_info.key].qty_yds = parseFloat(total).toFixed(2);
            this.roll_info.total_yds = parseFloat(total).toFixed(2);
        },
        calculateRow(bk_item) {
            // Calculate Required Qty
            const garmentsQty       = parseFloat(bk_item.garments_qty) || 0;
            const unitConsumption   = parseFloat(bk_item.unit_consumption) || 0;
            const required_qty      = garmentsQty * unitConsumption;

            if(this.bookingItem.costing_uom === 'Gross'){
                bk_item.required_qty = parseFloat(required_qty/144).toFixed(2);
            }else if(this.bookingItem.costing_uom === 'Dozen'){
                bk_item.required_qty = parseFloat(required_qty/12).toFixed(2);
            }else if(Number(this.$parent.fields.mr_buyer_b_id) === 68 && this.bookingItem.costing_uom === 'Yard'){
                bk_item.required_qty = Math.floor(required_qty);
            }else{
                bk_item.required_qty = Math.round(required_qty);
            }
            

            if(Number(bk_item.percentage) > 0)
            {
                let extra_qty           = parseFloat(bk_item.required_qty) * (parseFloat(bk_item.percentage)/100);
                extra_qty               = extra_qty < 1 && extra_qty > 0 ? 1 : Math.round(extra_qty);
                bk_item.required_qty    = parseFloat(bk_item.required_qty) + parseFloat(extra_qty);
                bk_item.extra_qty       = extra_qty;
            }else{
                if(this.$parent.buyer_items.hasOwnProperty(this.bookingItem.bom_id))
                {
                     $.each(this.$parent.buyer_items[this.bookingItem.bom_id], function(index, el) {
                        let toQty = el.to_qty !== null?el.to_qty:100000;
                        if (bk_item.required_qty >= el.form_qty && bk_item.required_qty <= toQty) {
                            bk_item.required_qty = parseFloat(bk_item.required_qty) + parseFloat(el.extra_qty);
                            return false;
                        }
                    });
                }
            }
            bk_item.required_qty -= parseFloat(bk_item.booked_qty||0);
            if(parseFloat(bk_item.required_qty) < 0)
            {
                bk_item.required_qty = 0;
            }

            // Calculate Booking Value
            bk_item.booking_qty       = parseFloat(bk_item.required_qty || 0);
            /*bk_item.booking_qty      -= Number.isFinite(+bk_item.adjustment_yds)
                                      ? +bk_item.adjustment_yds
                                      : 0;*/
            bk_item.booking_qty       = parseFloat(Math.max(0, bk_item.booking_qty - (+bk_item.adjustment_yds || 0))).toFixed(2);
            const unitPrice           = parseFloat(bk_item.unit_price) || 0;
            bk_item.price_variation   = (parseFloat(bk_item.unit_price||0) - parseFloat(this.bookingItem.total_price||0)).toFixed(4);
            bk_item.required_value    = parseFloat(bk_item.required_qty * unitPrice).toFixed(2);
            bk_item.booking_value     = parseFloat(bk_item.booking_qty * unitPrice).toFixed(2);
            this.bookingItem.change_status = true;
            this.calculateAll();
        },
        calculateRowTotal(bk_item) {
            // Calculate Booking Value
            const bookingQty = parseFloat(bk_item.booking_qty||0);
            const unitPrice = parseFloat(bk_item.unit_price||0);
            bk_item.price_variation = (parseFloat(bk_item.unit_price||0) - parseFloat(this.bookingItem.total_price||0)).toFixed(4);
            bk_item.booking_value = parseFloat(bookingQty * unitPrice).toFixed(2);
            this.bookingItem.change_status = true;
            this.calculateAll();
        },
        calculateAll(){
            let [total_garments_qty,total_booking_required_qty,total_booking_qty,total_adjust_qty,total_booking_value,total_booking_consumption] = [0,0,0,0,0,0];

            this.bookingItem.booking_data.forEach((bk_item) => {
                total_garments_qty += parseFloat(bk_item.garments_qty||0); 
                total_booking_required_qty += parseFloat(bk_item.required_qty||0);
                total_booking_qty  += parseFloat(bk_item.booking_qty||0);
                total_adjust_qty += Number.isFinite(+bk_item.adjustment_yds)
                                    ? +bk_item.adjustment_yds
                                    : 0;
                total_booking_value += parseFloat(bk_item.booking_value||0);
                total_booking_consumption += parseFloat(bk_item.unit_consumption||0);
            });

            this.bookingItem.total_garments_qty = parseInt(total_garments_qty);
            this.bookingItem.total_booking_required_qty = parseInt(total_booking_required_qty);
            this.bookingItem.total_booking_qty  = parseInt(total_booking_qty);
            this.bookingItem.total_adjust_qty  = parseFloat(total_adjust_qty).toFixed(2);
            this.bookingItem.total_booking_value        = parseFloat(total_booking_value).toFixed(2);
            this.bookingItem.total_unit_price        = parseInt(total_booking_qty) > 0 ? parseFloat(total_booking_value/total_booking_qty).toFixed(2) : 0;
            this.bookingItem.total_booking_consumption = this.bookingItem.booking_data.filter(bk_item => Number(bk_item.booking_qty) > 0).length > 0 ? parseFloat(total_booking_consumption/this.bookingItem.booking_data.filter(bk_item => Number(bk_item.booking_qty) > 0).length).toFixed(4) : 0;
            this.bookingItem.total_booking_price = (Number(this.bookingItem.total_booking_consumption||0) * Number(this.bookingItem.total_unit_price||0)).toFixed(4);
            this.bookingItem.total_booking_price_variation = (parseFloat(this.bookingItem.total_unit_price ||0) -  parseFloat(this.bookingItem.total_booking_price ||0)).toFixed(4);
            
            this.error_msg = [];
            if (parseFloat(this.bookingItem.total_booking_consumption) > parseFloat(this.bookingItem.unit_consumption)) {
                this.error_msg.push("Booking unit consumption must less than or equal to order unit consumption!");
            } 
            if (parseFloat(this.bookingItem.total_garments_qty) > parseFloat(this.bookingItem.garments_qty)) {
                this.error_msg.push("Booking garments quantity must less than or equal to order garments quantity!");
            } 
            if (parseFloat(this.bookingItem.total_booking_value) > (parseFloat(this.bookingItem.remaining_value)+1)) {
                this.error_msg.push("Booking value must less than or equal to remaining value!");
            }
        }
    }
}
</script>
<style scoped>
.form-control-sm {
    height: 30px !important;
    line-height: 30px !important;
}
.booking-card {
  border-radius: 8px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.fade-enter-active,
.fade-leave-active {
  transition: all 0.3s ease;
}
.fade-enter,
.fade-leave-to {
  opacity: 0;
  max-height: 0;
}

.summary-info {
  font-size: 0.9rem;
}

@media (max-width: 768px) {
  .summary-info span {
    display: block;
    margin-right: 0 !important;
    margin-bottom: 2px;
  }
}
.card-header{
  background: #fff;
  border-top-left-radius: 10px;
  border-top-right-radius: 10px;
}

.modal {
  background: rgba(0, 0, 0, 0.4);
}
.modal-dialog {
  margin-top: 5%;
}
.border-dashed {
  border: 1px dashed #d8d8d8 !important;
}
.border-bottom-dashed{
  border-bottom: 1px dashed #d8d8d8 !important;
}

.border-top-dashed{
  border-top: 1px dashed #d8d8d8 !important;
}
.table-success{
  background: #d7f3e3 !important;
}
.table-danger{
  background: #FFEBEE !important;
}
.table-info{
  background: #EDE7F6 !important;
}
.table-primary{
  background: #E0F7FA !important;
}
.pill-toggle {
  display: inline-flex;
  border-radius: 4px;
  background: #e7e7e7;
  cursor: pointer;
  overflow: hidden;
  font-size: 10px;
  color: #000;
}

.pill-toggle span {
  padding: 2px 7px;
  transition: 0.3s;
}

.pill-toggle span.active {
  background: #38c172;
  color: #fff;
}
.my-scroll {
  overflow: auto;
  scrollbar-width: thin; /* Firefox */
  scrollbar-color: #eeeeee transparent;
}

.my-scroll::-webkit-scrollbar {
  width: 5px;
}
.style_text{
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 125px;
    white-space: nowrap;
}
.top-sticky th{
    position: sticky;
    top: 0;
    background: #fff;
    border: 1px solid #ccc;
}
.sec-sticky th{
    position: sticky;
    top: 47px;
}
</style>
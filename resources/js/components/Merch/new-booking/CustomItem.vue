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
                    <span>{{ bookingItem.remaining_value || '0.00' }}</span>
                </div>
            </div>
            <div>
                
                <div class="btn-group column-hide-show bg-white mr-3" role="group">
                    <button id="per-page-dropdown" type="button"
                        class="btn btn-outline-warning btn-sm rounded-pill dropdown-toggle active"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="border-radius:5px !important;">
                        <i class="lar la-eye-slash"></i>
                    </button>
                    <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1"
                        style="padding: 25px" @click.stop>
                        <div class="dropdown-item">
                            <h6 class="bold">
                                Choose Required Columns
                            </h6>
                        </div>
                        <hr>
                        <div class="dropdown-item scroll">
                            <div class="row pt-2">
                            <div class="col-12 d-flex justify-content-between"
                                        v-for="(column, column_index) in columns"
                                        :key="column_index+'_'+index"
                                        style="padding-bottom: 0px; padding-top: 3px">

                                    <h6>{{ column.value }}</h6>

                                    <div class="custom-control custom-switch custom-switch-color custom-control-inline m-0">
                                        <input type="checkbox"
                                            class="custom-control-input bg-primary float-right"
                                            :id="`${column.key+'_'+column_index+'_'+index}`"
                                            v-model="column.visible" @click.stop>
                                        <label class="custom-control-label" style="min-width: 0px;" :for="`${column.key+'_'+column_index+'_'+index}`"></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="dropdown-item">
                            <button class="btn btn-sm btn-outline-danger float-right" type="button"
                                @click="resetColumnHide()"> Reset
                            </button>
                        </div>
                    </div>
                </div>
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
                            :reduce="uom => Number(uom.id)" placeholder="Choose UOM..." id="uom"></v-select>
                        <label for="uom">Booking UOM</label>
                    </div>

                    <!-- Article -->
                    <div class="form-group col-md-4 col-12 has-float-label mb-3" :class="['fabric','pocketing','interlining'].includes(bookingItem.ref_item) ? 'has-required' : ''">
                        <v-select v-model="bookingItem.mr_article_id" :options="Object.values($parent.articles)"
                            label="name" :reduce="art => Number(art.id)" placeholder="Choose Article..." id="mr_article_id">
                        </v-select>
                        <label for="mr_article_id">Article</label>
                    </div>

                    <!-- Remarks -->
                    <div class="form-group col-md-4 col-12 has-float-label mb-3">
                        <input type="text" v-model="bookingItem.remarks" class="form-control" id="remarks"
                            placeholder="Enter Remarks...">
                        <label for="remarks">Remarks</label>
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
                                <th><i class="fa fa-trash" aria-hidden="true"></i></th>
                                <th>SL</th>
                                <th v-for="(column,l) in columns" :key="l" v-show="column.visible">{{ column.value }}</th>
                                <th>Garments Qty</th>
                                <th>Unit Consumption</th>
                                <th class="text-capitalize">Unit Price ({{ bookingItem.uom ? $parent.uoms[bookingItem.uom].short_name : 'Pc' }})</th>
                                <th>Extra (%)</th>
                                <th class="text-capitalize">Required Qty ({{ bookingItem.uom ? $parent.uoms[bookingItem.uom].short_name : 'Pc' }})</th>
                                <th class="text-capitalize">Booking Qty ({{ bookingItem.uom ? $parent.uoms[bookingItem.uom].short_name : 'Pc' }})</th>
                                <th>Booking Value ({{ $parent.fields.currency_id ? $parent.currencies[$parent.fields.currency_id].currency_symbol : '$' }})</th>
                            </tr>
                            <tr class="text-primary font-weight-bold">
                                <th colspan="2"></th>  
                                <th v-for="(column,l) in columns" :key="l" v-show="column.visible"></th> 
                                <th>{{ bookingItem.garments_qty }}</th>
                                <th>{{ bookingItem.unit_consumption }}</th>
                                <th>{{ bookingItem.unit_price }}</th>
                                <th colspan="3"></th>
                                <th class="text-right">{{ bookingItem.total_value }}</th>
                            </tr>
                            <tr v-show="global_fields" class="table-success">
                                <th colspan="2"></th>  
                                <th v-for="(column,l) in columns" :key="l" v-show="column.visible"></th>
                                <th></th>
                                <th>
                                <input type="number" class="form-control form-control-sm text-center font-weight-bold bg-white"
                                    v-model.number="global_unit_consumption">
                                </th>
                                <th>
                                <input type="number" class="form-control form-control-sm text-center font-weight-bold bg-white"
                                    v-model.number="global_unit_price">
                                </th>
                                <th>
                                <input type="number" class="form-control form-control-sm text-center font-weight-bold bg-white"
                                    v-model.number="global_percentage">
                                </th>
                                <th></th>
                                <th>
                                <input type="number" class="form-control form-control-sm text-center font-weight-bold bg-white"
                                    v-model.number="global_booking_qty">
                                </th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(bk_item,i) in bookingItem.booking_data" class="text-center">
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-danger add-more-icon"  @click="removeRow(i)">
                                        <i class="fa fa-minus-square"></i>
                                    </button>
                                </td>
                                <td>{{ i + 1 }}</td>
                                <template v-for="(column,l) in columns" >
                                    <td v-show="column.visible" :key="`${i+'_'+l}`">
                                        
                                        <template v-if="column.key === 'po_id'">
                                            <v-select style="min-width:100px" v-model="bk_item.po_id" :filterable="false" :options="bookingItem.po_data" label="po_no"
                                                :reduce="(item) => item.po_id" :id="`${column.key}_${i+'_'+l}`"  placeholder="Search PO">
                                            </v-select>
                                        </template>
                                
                                        <v-select style="min-width:100px" v-if="column.key === 'cnt_id'" class="select-data" :id="`${column.key}_${i+'_'+l}`" v-model="bk_item.cnt_id" :options="bk_item.po_id ? bookingItem.country_data.filter(c => Number(c.po_id) === Number(bk_item.po_id)) : countryData"
                                        label="cnt_name" :reduce="(item) => item.cnt_id" >
                                        </v-select>
                                    
                                        <v-select style="min-width:100px" v-if="column.key === 'clr_id'" class="select-data" :id="`${column.key}_${i+'_'+l}`" v-model="bk_item.clr_id" :options="bk_item.po_id ? bookingItem.color_data.filter(c => Number(c.po_id) === Number(bk_item.po_id)) : colorData"
                                        label="clr_name" :reduce="(item) => item.clr_id" >
                                        </v-select>
                                    
                                        <v-select style="min-width:100px"  v-if="column.key === 'size_id'" class="select-data" :id="`${column.key}_${i+'_'+l}`" v-model="bk_item.size_id" :options="bk_item.po_id ? bookingItem.size_data.filter(c => Number(c.po_id) === Number(bk_item.po_id)) : sizeData"
                                        label="size_name" :reduce="(item) => item.size_id" >
                                        </v-select>
                                        <input v-if="column.key === 'size_length'" type="text" :id="`${column.key}_${i+'_'+l}`" v-model="bk_item.size_length" class="form-control text-center">
                                    
                                      
                                    </td>
                                </template>
                                <td><input type="text" v-model="bk_item.garments_qty" @input="calculateRow(bk_item)" class="form-control form-control-sm text-center"></td>
                                <td><input type="text" v-model="bk_item.unit_consumption" @input="calculateRow(bk_item)" class="form-control form-control-sm text-center"></td>
                                <td><input type="text" v-model="bk_item.unit_price" @input="calculateRowTotal(bk_item)" class="form-control form-control-sm text-center"></td>
                                <td>
                                  <input type="number" class="form-control form-control-sm text-center"
                                    v-model.number="bk_item.percentage">
                                </td>
                                <td class="table-primary text-center">{{ bk_item.required_qty }}</td>
                                <td class="table-warning"><input type="text" v-model="bk_item.booking_qty"  @input="calculateRowTotal(bk_item)" class="form-control form-control-sm bg-white text-center"></td>
                                <td class="table-info text-right">{{ bk_item.booking_value }}</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr class="text-center font-weight-bold">
                                <th colspan="2">Total</th>
                                <th v-for="(column,l) in columns" :key="l" v-show="column.visible"></th> 
                                <th>{{ bookingItem.total_garments_qty }}</th>
                                <th>{{ bookingItem.total_booking_consumption }}</th>
                                <th>{{ bookingItem.total_unit_price }}</th>
                                <th></th>
                                <th>{{ bookingItem.total_booking_required_qty }}</th>
                                <th>{{ bookingItem.total_booking_qty }}</th>
                                <th class="text-right">{{ bookingItem.total_booking_value }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <button type="button" class="btn btn-sm btn-outline-success" style="float: left;" data-toggle="tooltip" 
                data-placement="top" title="" data-original-title="Add Additional" @click="addMoreRow()">
                    <i class="fa fa-plus-square"></i>
                </button>
            </div>
        </transition>
    </div>
</template>
<script>
export default {
    name: "CustomItem",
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
            bookingItem: this.item,
            showUploadModal: false,
            global_fields: false,
            global_percentage: null,
            global_unit_consumption: null,
            global_unit_price: null,
            global_booking_qty: null,
            error_msg: [],
            columns: [
                { key: 'po_id', value: 'PO No', visible: false },
                { key: 'cnt_id', value: 'Country', visible: false },
                { key: 'clr_id', value: 'Color', visible: false },
                { key: 'size_id', value: 'Size', visible: false },
                { key: 'size_length', value: 'Size Length', visible: false }
            ]
        }
    },
    watch: {
        bookingItem: {
            deep: true,
            handler(newVal) {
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
        countryData(){
            return this.bookingItem.country_data.length ? Object.values(
                    this.bookingItem.country_data.reduce((acc, item) => {
                        acc[item.cnt_id] = item;
                        return acc;
                    }, {})
                ) : [];
        },
        colorData(){
            return this.bookingItem.color_data.length ? Object.values(
                    this.bookingItem.color_data.reduce((acc, item) => {
                        acc[item.clr_id] = item;
                        return acc;
                    }, {})
                ) : [];
        },
        sizeData(){
            return this.bookingItem.size_data.length ? Object.values(
                    this.bookingItem.size_data.reduce((acc, item) => {
                        acc[item.size_id] = item;
                        return acc;
                    }, {})
                ) : [];
        },
    },
    created() {

    },
    methods: {
        resetColumnHide()
        {
            this.columns.forEach(col => {
                col.visible = false;
            });
        },
        addMoreRow() {
            const newRow = {
                po_id: null,
                cnt_id: null,
                clr_id: null,
                size_id: null,
                size_length: '',
                garments_qty:null,
                unit_consumption: this.global_unit_consumption || null,
                unit_price: this.global_unit_price || null,
                total_price: null,
                price_variation: null,
                percentage: this.global_percentage || null,
                extra_qty: null,
                required_qty: null,
                booked_qty: this.bookingItem.booked_qty || null,
                booking_qty: null,
                booking_value: null,
                required_value: null,
            };
            this.bookingItem.booking_data.push(newRow);
        },
        removeRow(index) {
            if(confirm('Are you sure to remove this row?')){
                this.bookingItem.booking_data.splice(index, 1);
            }
        },
        calculateRow(bk_item) {
            // Calculate Required Qty
            const garmentsQty = parseFloat(bk_item.garments_qty) || 0;
            const unitConsumption = parseFloat(bk_item.unit_consumption) || 0;
            bk_item.required_qty = parseInt(garmentsQty * unitConsumption);

            if(Number(bk_item.percentage) > 0)
            {
                let extra_qty = parseFloat(bk_item.required_qty) * (parseFloat(bk_item.percentage)/100);
                extra_qty =  extra_qty < 1 && extra_qty > 0 ? 1 : Math.round(extra_qty);
                bk_item.required_qty = parseFloat(bk_item.required_qty) + parseFloat(extra_qty);
                bk_item.extra_qty = extra_qty;
            }
            // Calculate Booking Value
            bk_item.booking_qty = parseFloat(bk_item.required_qty || 0);
            const unitPrice = parseFloat(bk_item.unit_price) || 0;
            bk_item.required_value = parseFloat(bk_item.required_qty * unitPrice).toFixed(2);
            bk_item.booking_value = parseFloat(bk_item.booking_qty * unitPrice).toFixed(2);
            this.calculateAll();
        },
        calculateRowTotal(bk_item) {
            // Calculate Booking Value
            const bookingQty = parseFloat(bk_item.booking_qty||0);
            const unitPrice = parseFloat(bk_item.unit_price||0);
            bk_item.booking_value = parseFloat(bookingQty * unitPrice).toFixed(2);
            this.calculateAll();
        },
        calculateAll(){
            let [total_garments_qty,total_booking_required_qty,total_booking_qty,total_booking_value,total_booking_consumption] = [0,0,0,0,0];

            this.bookingItem.booking_data.forEach((bk_item) => {
                total_garments_qty += parseFloat(bk_item.garments_qty||0); 
                total_booking_required_qty += parseFloat(bk_item.required_qty||0);
                total_booking_qty  += parseFloat(bk_item.booking_qty||0);
                total_booking_value += parseFloat(bk_item.booking_value||0);
                total_booking_consumption += parseFloat(bk_item.unit_consumption||0);
            });

            this.bookingItem.total_garments_qty = parseInt(total_garments_qty);
            this.bookingItem.total_booking_required_qty = parseInt(total_booking_required_qty);
            this.bookingItem.total_booking_qty  = parseInt(total_booking_qty);
            this.bookingItem.total_booking_value        = parseFloat(total_booking_value).toFixed(2);
            this.bookingItem.total_unit_price        = parseInt(total_booking_qty) > 0 ? parseFloat(total_booking_value/total_booking_qty).toFixed(2) : 0;
            this.bookingItem.total_booking_consumption = this.bookingItem.booking_data.filter(bk_item => Number(bk_item.booking_qty) > 0).length > 0 ? parseFloat(total_booking_consumption/this.bookingItem.booking_data.filter(bk_item => Number(bk_item.booking_qty) > 0).length).toFixed(4) : 0;
            this.error_msg = [];
            if (parseFloat(this.bookingItem.total_booking_consumption) > parseFloat(this.bookingItem.unit_consumption)) {
                this.error_msg.push("Booking unit consumption must less than or equal to order unit consumption!");
            } 
            if (parseFloat(this.bookingItem.total_garments_qty) > parseFloat(this.bookingItem.garments_qty)) {
                this.error_msg.push("Booking garments quantity must less than or equal to order garments quantity!");
            } 
            if (parseFloat(this.bookingItem.total_booking_value) > parseFloat(this.bookingItem.remaining_value)) {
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
::v-deep .vs__dropdown-toggle {
  height: 30px !important;
  padding: 1px 0 4px !important;
}
::v-deep(.table-bordered .vs__dropdown-toggle) {
  height: 30px !important;
  padding: 1px 0 4px !important;
}

::v-deep(.table-bordered .vs__selected) {
  font-size: 10px !important;
}
::v-deep(.vs--disabled .vs__clear),
::v-deep(.vs--disabled .vs__dropdown-toggle),
::v-deep(.vs--disabled .vs__open-indicator),
::v-deep(.vs--disabled .vs__search),
::v-deep(.vs--disabled .vs__selected) {
  background-color: transparent !important;
}
.table-bordered input {font-size: 10.5px !important;min-width: 60px !important;height: 28px !important;}
.my-scroll {
  overflow: auto;
  scrollbar-width: thin; /* Firefox */
  scrollbar-color: #eeeeee transparent;
}

.my-scroll::-webkit-scrollbar {
  width: 5px;
}
::v-deep .vs__selected {
    max-width: 150px !important;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    display: block;
}

/* dropdown toggle container */
::v-deep .vs__dropdown-toggle {
    overflow: hidden;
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
.style_text{
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 125px;
    white-space: nowrap;
}
</style>
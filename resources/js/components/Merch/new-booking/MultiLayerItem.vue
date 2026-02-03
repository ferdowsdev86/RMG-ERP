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
                    <span class="mr-4 ">{{ bookingItem.stl_no || '-' }}</span>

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
                    <div class="form-group col-md-2 col-12 has-float-label mb-3">
                        <v-select v-model="bookingItem.uom" :options="Object.values($parent.uoms)" label="name"
                            :reduce="uom => Number(uom.id)" @input="bookingItem.change_status = true" placeholder="Choose UOM..." id="uom"></v-select>
                        <label for="uom">Booking UOM</label>
                    </div>

                    <!-- Article -->
                    <div class="form-group col-md-4 col-12 has-float-label mb-3" :class="['fabric','pocketing','interlining'].includes(bookingItem.ref_item) ? 'has-required' : ''">
                        <v-select v-model="bookingItem.mr_article_id" :options="Object.values($parent.articles)"
                            label="name" :reduce="art => Number(art.id)" @input="bookingItem.change_status = true" placeholder="Choose Article..." id="mr_article_id">
                        </v-select>
                        <label for="mr_article_id">Article</label>
                    </div>

                    <!-- Remarks -->
                    <div class="form-group col-md-4 col-12 has-float-label mb-3">
                        <input type="text" v-model="bookingItem.remarks" @input="bookingItem.change_status = true" class="form-control" id="remarks"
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
                            <th>SL</th>
                            <th>{{ lastColumnName }}</th>
                            <th>Garments Qty</th>
                            <th>Unit Consumption</th>
                            <th class="text-capitalize">Unit Price ({{ bookingItem.uom ? $parent.uoms[bookingItem.uom].short_name : 'Pc' }})</th>
                            <th class="text-capitalize">Total Price ({{ bookingItem.uom ? $parent.uoms[bookingItem.uom].short_name : 'Pc' }})</th>
                            <th>Price Variation</th>
                            <th>Extra (%)</th>
                            <th class="text-capitalize">Required Qty ({{ bookingItem.uom ? $parent.uoms[bookingItem.uom].short_name : 'Pc' }})</th>
                            <th class="text-capitalize">Booked Qty ({{ bookingItem.uom ? $parent.uoms[bookingItem.uom].short_name : 'Pc' }})</th>
                            <th class="text-capitalize">Booking Qty ({{ bookingItem.uom ? $parent.uoms[bookingItem.uom].short_name : 'Pc' }})</th>
                            <th>Booking Value ({{ $parent.fields.currency_id ? $parent.currencies[$parent.fields.currency_id].currency_symbol : '$' }})</th>
                        </tr>
                        <tr class="text-primary font-weight-bold">
                          <th colspan="2"></th>
                          <th>{{ bookingItem.garments_qty }}</th>
                          <th>{{ bookingItem.unit_consumption }}</th>
                          <th>{{ bookingItem.unit_price }}</th>
                          <th>{{ bookingItem.total_price }}</th>
                          <th colspan="2"></th>
                          <th>{{ bookingItem.required_qty }}</th>
                          <th>{{ bookingItem.booked_qty }}</th>
                          <th></th>
                          <th>{{ bookingItem.total_value }}</th>
                        </tr>
                        <tr v-show="global_fields" class="table-success">
                            <th colspan="3"></th>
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
                        <template v-for="(bk_item,i) in bookingItem.booking_data">
                            <tr class="text-center" :key="i">
                                <td class="text-left" style="white-space: nowrap;" colspan="3">
                                  <button type="button" class="btn btn-xs mr-2" style="padding: 3px 5px !important;"
                                        @click="bk_item.expand = !bk_item.expand"
                                        :class="bk_item.expand ? 'btn-outline-danger' : 'btn-outline-success'">
                                        <i :class="bk_item.expand ? 'fa fa-angle-up' : 'fa fa-angle-down'"></i>
                                    </button>
                                  <template v-for="(column_name,column_key) in exceptLastColumns">
                                    <span class="text-primary font-weight-bold" v-if="column_name === 'PO NO.'" :key="`${i}_${column_key}`"> PO NO.: {{ bk_item.po_no }}</span>
                                    <span class="text-primary font-weight-bold" v-else-if="column_name === 'Country'" :key="`${i}_${column_key}`"> Country: {{ bk_item.cnt_name }}</span>
                                    <span class="text-primary font-weight-bold" v-else-if="column_name === 'Color'" :key="`${i}_${column_key}`"> Color: {{ bk_item.color_text }}</span>
                                  </template>
                                </td>
                                <td><input type="text" v-model="bk_item.global_consumption" :id="`${i}global_consumption`" @input="first_layer_global_unit_consumption(bk_item)" class="form-control form-control-sm text-center font-weight-bold text-primary"></td>
                                <td><input type="text" v-model="bk_item.global_price" :id="`${i}global_price`" @input="first_layer_global_unit_price(bk_item)" class="form-control form-control-sm text-center font-weight-bold text-primary"></td>
                                <td class="font-weight-bold text-primary">{{ bk_item.total_price }}</td>
                                <td></td>
                                <td>
                                  <input type="number" class="form-control form-control-sm text-center font-weight-bold text-primary"
                                    v-model.number="bk_item.percentage" :id="`${i}percentage`" @input="first_layer_global_percentage(bk_item)">
                                </td>
                                <td colspan="2"></td>
                                <td>
                                  <input type="number" class="form-control form-control-sm text-center font-weight-bold text-primary"
                                    v-model.number="bk_item.global_booking_qty" :id="`${i}global_booking_qty`" @input="first_layer_global_booking_qty(bk_item)">
                                </td>
                                <td></td>
                            </tr>
                            <tr v-for="(size,j) in bk_item.sizes" :key="`${i}_${j}`" class="text-center" v-show="bk_item.expand">
                                <td>{{ j+1 }}</td>
                                <td><strong>{{ size.size_name }}</strong></td>
                                <td>
                                  <template v-if="bk_item.po_no">
                                      {{ size.garments_qty }}
                                  </template>
                                  <template v-else>
                                    <input type="text" v-model="size.garments_qty" :id="`${i}_${j}garments_qty`" @input="calculateRow(size)" class="form-control form-control-sm text-center">
                                  </template>
                                </td>
                                <td><input type="text" v-model="size.unit_consumption" :id="`${i}_${j}unit_consumption`" @input="calculateRow(size)" class="form-control form-control-sm text-center"></td>
                                <td><input type="text" v-model="size.unit_price" :id="`${i}_${j}unit_price`" @input="calculateRowTotal(size)" class="form-control form-control-sm text-center"></td>
                                <td>{{ size.total_price }}</td>
                                <td>{{ size.price_variation }}</td>
                                 <td>
                                  <input type="number" class="form-control form-control-sm text-center"  @input="calculateRow(size)"
                                    v-model.number="size.percentage"  :id="`${i}_${j}percentage`">
                                </td>
                                <td class="table-primary">{{ size.required_qty }}</td>
                                <td class="table-danger">{{ size.booked_qty }}</td>
                                <td class="table-warning"><input type="text" v-model="size.booking_qty"  :id="`${i}_${j}booking_qty`" @input="calculateRowTotal(size)" class="form-control form-control-sm bg-white text-center"></td>
                                <td class="table-info text-right">{{ size.booking_value }}</td>
                            </tr>
                            <tr class="text-center font-weight-bold" :key="i">
                                <td class="text-left" style="white-space: nowrap;" colspan="2">Sub Total</td>
                                <td>{{ bk_item.garments_qty }}</td>
                                <td>{{ bk_item.unit_consumption }}</td>
                                <td>{{ bk_item.unit_price }}</td>
                                <td>{{ bk_item.total_price }}</td>
                                <td>{{ bk_item.price_variation }}</td>
                                <td></td>
                                <td class="table-primary">{{ bk_item.required_qty }}</td>
                                <td class="table-danger"></td>
                                <td class="table-warning">{{ bk_item.booking_qty }}</td>
                                <td class="table-info text-right">{{ bk_item.booking_value }}</td>
                            </tr>
                        </template>
                    </tbody>
                    <tfoot>
                        <tr class="text-center">
                            <th colspan="2" class="text-left pl-3">Total</th>
                            <th>{{ bookingItem.total_garments_qty }}</th>
                            <th>{{ bookingItem.total_booking_consumption }}</th>
                            <th>{{ bookingItem.total_unit_price }}</th>
                            <th>{{ bookingItem.total_booking_price }}</th>
                            <th>{{ bookingItem.total_booking_price_variation }}</th>
                            <th></th>
                            <th>{{ bookingItem.total_booking_required_qty }}</th>
                            <th>{{ bookingItem.total_booked_qty }}</th>
                            <th>{{ bookingItem.total_booking_qty }}</th>
                            <th class="text-right" :class="Number(bookingItem.total_booking_value || 0) > Number(bookingItem.remaining_value || 0) ? 'text-danger' : ''">{{ bookingItem.total_booking_value }}</th>
                        </tr>
                    </tfoot>
                </table>
                </div>
            </div>
        </transition>
    </div>
</template>
<script>
export default {
    name: "MultiLayerItem",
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
            error_msg:[]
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
                // item.percentage = val;
                // this.calculateRow(item);
                bk_item.sizes.forEach(size => {
                  size.percentage = val;
                  this.calculateRow(size);
                });
            });
        },

         global_unit_consumption(val) {

            this.bookingItem.booking_data.forEach(bk_item => {
                // bk_item.global_consumption = val;
                // this.first_layer_global_unit_consumption(bk_item);
                bk_item.sizes.forEach(size => {
                  size.unit_consumption = val;
                  this.calculateRow(size);
                });
            });
        },

        global_unit_price(val) {

            this.bookingItem.booking_data.forEach(bk_item => {
                // bk_item.global_unit_price = val;
                // this.first_layer_global_unit_consumption(bk_item);
                bk_item.sizes.forEach(size => {
                  size.unit_price = val;
                  this.calculateRowTotal(size);
                });
            });
        },

        global_booking_qty(val) {

            this.bookingItem.booking_data.forEach(bk_item => {
                // bk_item.global_booking_qty = val;
                // this.first_layer_global_booking_qty(bk_item);
                bk_item.sizes.forEach(size => {
                  size.booking_qty = val;
                  this.calculateRowTotal(size);
                });
            });
        }
    },
    created() {
      
    },
    computed:{
      lastColumnName() {
          const cols = Object.values(this.bookingItem.columns || {});
          return cols.length ? cols[cols.length - 1] : '';
      },
      exceptLastColumns() {
          const cols = Object.values(this.bookingItem.columns || {});
          return cols.length ? cols.slice(0, -1) : [];
      }
    },
    methods: {
      first_layer_global_percentage(bk_item) {
        bk_item.sizes.forEach(size => {
          size.percentage = bk_item.percentage;
          this.calculateRow(size);
        });
      },

      first_layer_global_unit_consumption(bk_item) {
        bk_item.sizes.forEach(size => {
          size.unit_consumption = bk_item.global_consumption;
          this.calculateRow(size);
        });
      },

      first_layer_global_unit_price(bk_item) {
        bk_item.sizes.forEach(size => {
          size.unit_price = bk_item.global_price;
          this.calculateRowTotal(size);
        });
      },

      first_layer_global_booking_qty(bk_item) {
        bk_item.sizes.forEach(size => {
          size.booking_qty = bk_item.global_booking_qty;
          this.calculateRowTotal(size);
        });
      },
      calculateRow(size) {
        // Calculate Required Qty
        const garmentsQty       = parseFloat(size.garments_qty) || 0;
        const unitConsumption   = parseFloat(size.unit_consumption) || 0;
        const required_qty      = garmentsQty * unitConsumption;

          if(this.bookingItem.costing_uom === 'Gross'){
              size.required_qty = parseFloat(required_qty/144).toFixed(2);
          }else if(this.bookingItem.costing_uom === 'Dozen'){
              size.required_qty = parseFloat(required_qty/12).toFixed(2);
          }else if(Number(this.$parent.fields.mr_buyer_b_id) === 68 && this.bookingItem.costing_uom === 'Yard'){
              size.required_qty = Math.floor(required_qty);
          }else{
              size.required_qty = Math.round(required_qty);
          }

        if(Number(size.percentage) > 0)
        {
          let extra_qty       = parseFloat(size.required_qty) * (parseFloat(size.percentage)/100);
          extra_qty           = extra_qty < 1 && extra_qty > 0 ? 1 : Math.round(extra_qty);
          size.required_qty   = parseFloat(size.required_qty) + parseFloat(extra_qty);
          size.extra_qty      = extra_qty;
        }else{
          if(this.$parent.buyer_items.hasOwnProperty(this.bookingItem.bom_id))
            {
              $.each(this.$parent.buyer_items[this.bookingItem.bom_id], function(index, el) {
                let toQty = el.to_qty !== null?el.to_qty:100000;
                if (size.required_qty >= el.form_qty && size.required_qty <= toQty) {
                    size.required_qty = parseFloat(size.required_qty) + parseFloat(el.extra_qty);
                    return false;
                }
              });
            }
        }
        size.required_qty -= parseFloat(size.booked_qty||0);
        if(parseFloat(size.required_qty) < 0)
        {
            size.required_qty = 0;
        }
        // Calculate Booking Value
        size.booking_qty        = parseFloat(size.required_qty || 0);
        const unitPrice         = parseFloat(size.unit_price) || 0;
        size.price_variation    = (parseFloat(size.unit_price||0) - parseFloat(this.bookingItem.total_price||0)).toFixed(4);
        size.required_value     = parseFloat(size.required_qty * unitPrice).toFixed(2);
        size.booking_value      = parseFloat(size.booking_qty * unitPrice).toFixed(2);
        size.total_price = (unitPrice * Number(size.unit_consumption||0)).toFixed(4);
        size.price_variation = (unitPrice - Number(size.total_price)).toFixed(4);
        this.bookingItem.change_status = true;
        this.calculateAll();
      },
      calculateRowTotal(size) {
          // Calculate Booking Value
          const bookingQty = parseFloat(size.booking_qty||0);
          const unitPrice = parseFloat(size.unit_price||0);
          size.price_variation = (parseFloat(size.unit_price||0) - parseFloat(this.bookingItem.total_price||0)).toFixed(4);
          size.booking_value = parseFloat(bookingQty * unitPrice).toFixed(2);
          size.total_price = (unitPrice * Number(size.unit_consumption||0)).toFixed(4);
          size.price_variation = (unitPrice - Number(size.total_price)).toFixed(4);
          this.bookingItem.change_status = true;
          this.calculateAll();
      },
      calculateAll(){
        let [total_garments_qty,total_booking_required_qty,total_booking_qty,total_booking_value,total_booking_consumption] = [0,0,0,0,0];

        this.bookingItem.booking_data.forEach((bk_item) => {
          bk_item.sizes.forEach((size) => {
            total_garments_qty += parseFloat(size.garments_qty||0); 
            total_booking_required_qty += parseFloat(size.required_qty||0);
            total_booking_qty  += parseFloat(size.booking_qty||0);
            total_booking_value += parseFloat(size.booking_value||0);
            total_booking_consumption += parseFloat(size.unit_consumption||0);
          });
          bk_item.garments_qty = parseInt(bk_item.sizes.reduce((sum, size) => sum + (parseFloat(size.garments_qty) || 0), 0));
          bk_item.required_qty = parseInt(bk_item.sizes.reduce((sum, size) => sum + (parseFloat(size.required_qty) || 0), 0));
          bk_item.booking_qty = parseInt(bk_item.sizes.reduce((sum, size) => sum + (parseFloat(size.booking_qty) || 0), 0));
          bk_item.booking_value = parseInt(bk_item.sizes.reduce((sum, size) => sum + (parseFloat(size.booking_value) || 0), 0));
          bk_item.unit_consumption = bk_item.sizes.length > 0 ? (parseInt(bk_item.sizes.reduce((sum, size) => sum + (parseFloat(size.unit_consumption) || 0), 0))/bk_item.sizes.length).toFixed(4) : 0;
          bk_item.unit_price = parseFloat(bk_item.booking_qty) > 0 ? parseFloat(bk_item.booking_value/bk_item.booking_qty).toFixed(4) : 0;
          bk_item.total_price = (Number(bk_item.unit_consumption||0) * Number(bk_item.unit_price||0)).toFixed(4);
          bk_item.price_variation = (parseFloat(bk_item.unit_price ||0) -  parseFloat(bk_item.total_price ||0)).toFixed(4);
        });

        this.bookingItem.total_garments_qty                   = parseInt(total_garments_qty);
        this.bookingItem.total_booking_required_qty           = parseInt(total_booking_required_qty);
        this.bookingItem.total_booking_qty                    = parseInt(total_booking_qty);
        this.bookingItem.total_booking_value                  = parseFloat(total_booking_value).toFixed(2);
        this.bookingItem.total_unit_price                     = parseInt(total_booking_qty) > 0 ? parseFloat(total_booking_value/total_booking_qty).toFixed(2) : 0;
        const total_size                                      = this.bookingItem.booking_data.flatMap(item => item.sizes).filter(size => Number(size.booked_qty) > 0).length;
        this.bookingItem.total_booking_consumption            = Number(total_size) > 0 ? parseFloat(total_booking_consumption/total_size).toFixed(4) : 0;
        this.bookingItem.total_booking_price                  = (Number(this.bookingItem.total_booking_consumption||0) * Number(this.bookingItem.total_unit_price||0)).toFixed(4);
        this.bookingItem.total_booking_price_variation        = (parseFloat(this.bookingItem.total_unit_price ||0) -  parseFloat(this.bookingItem.total_booking_price ||0)).toFixed(4);
        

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

.upload-box {
  cursor: pointer;
  border: 2px dashed #cfd8dc;
  background-color: #fafafa;
  transition: all 0.25s ease;
}
.upload-box:hover {
  border-color: #0cafc2 !important;
  box-shadow: 0 0 6px rgba(0, 123, 255, 0.2);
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
</style>
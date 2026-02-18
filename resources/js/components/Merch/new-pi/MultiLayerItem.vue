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

                     <span class="font-weight-bold mr-3">Booking No:</span>
                    <span class="mr-4 ">{{ bookingItem.mr_booking_id.join(', ') || '-' }}</span>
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
                    <div class="form-group col-md-2 col-12 has-float-label mb-3">
                        <input type="text" class="form-control" :value="$parent.uoms[bookingItem.uom]?.name || '-'" readonly>
                        <label for="uom">UOM</label>
                    </div>
                    <div class="form-group col-md-2 col-12 has-float-label mb-3">
                        <input type="text" class="form-control" :value="bookingItem.art_name || '-'" readonly>
                        <label for="uom">Article</label>
                    </div>
                    <div class="form-group col-md-2 col-12 has-float-label mb-3">
                        <input type="text" class="form-control" :value="bookingItem.lc_contract_no || '-'" readonly>
                        <label for="uom">Contract No.</label>
                    </div>
                    <div class="form-group col-md-2 col-12 has-float-label mb-3">
                        <input type="text" class="form-control" v-model="bookingItem.hs_code">
                        <label for="uom">H.S. Code</label>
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
                            <th class="text-capitalize">Booking Qty ({{ bookingItem.uom ? $parent.uoms[bookingItem.uom].short_name : 'Pc' }})</th>
                            <th class="text-capitalize">PI Qty ({{ bookingItem.uom ? $parent.uoms[bookingItem.uom].short_name : 'Pc' }})</th>
                            <th>PI Value ({{ $parent.fields.currency_id ? $parent.currencies[$parent.fields.currency_id].currency_symbol : '$' }})</th>
                        </tr>
                        <tr class="text-primary font-weight-bold">
                          <th colspan="2"></th>
                          <th>{{ bookingItem.booking_garments_qty }}</th>
                          <th>{{ bookingItem.booking_unit_consumption }}</th>
                          <th>{{ bookingItem.total_price }}</th>
                          <th>{{ bookingItem.booking_qty }}</th>
                          <th></th>
                          <th class="text-right">{{ bookingItem.booking_value }}</th>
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
                            <th></th>
                             <th>
                              <input type="number" class="form-control form-control-sm text-center font-weight-bold bg-white"
                                v-model.number="global_pi_qty">
                            </th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template v-for="(bk_item,i) in bookingItem.pi_data">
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
                                <td><input type="text" v-model="bk_item.global_consumption" @input="first_layer_global_unit_consumption(bk_item)" class="form-control form-control-sm text-center font-weight-bold text-primary"></td>
                                <td><input type="text" v-model="bk_item.global_price" @input="first_layer_global_unit_price(bk_item)" class="form-control form-control-sm text-center font-weight-bold text-primary"></td>
                                <td></td>
                                <td>
                                  <input type="number" class="form-control form-control-sm text-center font-weight-bold text-primary"
                                    v-model.number="bk_item.global_pi_qty" @input="first_layer_global_pi_qty(bk_item)">
                                </td>
                                <td></td>
                            </tr>
                            <tr v-for="(size,j) in bk_item.sizes" :key="`${i}_${j}`" class="text-center" v-show="bk_item.expand">
                                <td>{{ j+1 }}</td>
                                <td><strong>{{ size.size_name }}</strong></td>
                                <td>
                                    <input type="text" v-model="size.pi_garments_qty" @input="calculateRow(size)" class="form-control form-control-sm text-center">
                                </td>
                                <td><input type="text" v-model="size.pi_unit_consumption" @input="calculateRow(size)" class="form-control form-control-sm text-center"></td>
                                <td><input type="text" v-model="size.unit_price" @input="calculateRowTotal(size)" class="form-control form-control-sm text-center"></td>
                                <td class="table-success">{{ size.booking_qty }}</td>
                                <td class="table-primary"><input type="text" v-model="size.pi_qty" @input="calculateRowTotal(size)" class="form-control form-control-sm bg-white text-center"></td>
                                <td class="table-info"><input type="text" v-model="size.pi_value" @input="calculateRowPrice(size)" class="form-control form-control-sm bg-white text-right"></td>
                            </tr>
                            <tr class="text-center font-weight-bold" :key="i">
                                <td class="text-left" style="white-space: nowrap;" colspan="2">Sub Total</td>
                                <td>{{ bk_item.pi_garments_qty }}</td>
                                <td>{{ bk_item.pi_unit_consumption }}</td>
                                <td>{{ bk_item.unit_price }}</td>
                                <td class="table-success">{{ bk_item.booking_qty }}</td>
                                <td class="table-primary">{{ bk_item.pi_qty }}</td>
                                <td class="table-info text-right">{{ bk_item.pi_value }}</td>
                            </tr>
                        </template>
                    </tbody>
                    <tfoot>
                        <tr class="text-center">
                            <th colspan="2" class="text-left pl-3">Total</th>
                            <th>{{ bookingItem.pi_garments_qty }}</th>
                            <th>{{ bookingItem.pi_unit_consumption }}</th>
                            <th>{{ bookingItem.unit_price }}</th>
                            <th></th>
                            <th>{{ bookingItem.pi_qty }}</th>
                            <th class="text-right">{{ bookingItem.pi_value }}</th>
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
            global_pi_qty: null,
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

         global_unit_consumption(val) {

            this.bookingItem.booking_data.forEach(bk_item => {
                bk_item.global_consumption = val;
                this.first_layer_global_unit_consumption(bk_item);
            });
        },

        global_unit_price(val) {

            this.bookingItem.booking_data.forEach(bk_item => {
                bk_item.global_unit_price = val;
                this.first_layer_global_unit_consumption(bk_item);
            });
        },

        global_pi_qty(val) {

            this.bookingItem.booking_data.forEach(bk_item => {
                bk_item.global_pi_qty = val;
                this.first_layer_global_pi_qty(bk_item);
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

      first_layer_global_unit_consumption(bk_item) {
        bk_item.sizes.forEach(size => {
          size.pi_unit_consumption = bk_item.global_consumption;
          this.calculateRow(size);
        });
      },

      first_layer_global_unit_price(bk_item) {
        bk_item.sizes.forEach(size => {
          size.unit_price = bk_item.global_unit_price;
          this.calculateRowTotal(size);
        });
      },

      first_layer_global_pi_qty(bk_item) {
        bk_item.sizes.forEach(size => {
          size.pi_qty = bk_item.global_pi_qty;
          this.calculateRowTotal(size);
        });
      },
      calculateRow(size) {
        // Calculate Required Qty
        const garmentsQty = parseFloat(size.garments_qty) || 0;
        const unitConsumption = parseFloat(size.unit_consumption) || 0;
        size.pi_qty = parseInt(garmentsQty * unitConsumption);
        const unitPrice = parseFloat(size.unit_price) || 0;
        size.pi_value = parseFloat(size.pi_qty * unitPrice).toFixed(2);
        this.bookingItem.change_status = true;
        this.calculateAll();
      },
      calculateRowTotal(size) {
          // Calculate PI Value
          const piQty = parseFloat(size.pi_qty||0);
          const unitPrice = parseFloat(size.unit_price||0);
          size.pi_value = parseFloat(piQty * unitPrice).toFixed(2);
          this.bookingItem.change_status = true;
          this.calculateAll();
      },
      calculateRowPrice(size) {
          // Calculate PI Unit Price
          const piQty = parseFloat(size.pi_qty||0);
          const piValue = parseFloat(size.pi_value||0);
          size.unit_price = piQty > 0 && piValue > 0 ? (piValue/piQty).toFixed(4) : 0;
          this.bookingItem.change_status = true;
          this.calculateAll();
      },
      calculateAll(){
        let [pi_garments_qty,pi_qty,pi_value,pi_unit_consumption] = [0,0,0,0,0];

        this.bookingItem.pi_data.forEach((bk_item) => {
          bk_item.sizes.forEach((size) => {
            pi_garments_qty += parseFloat(size.pi_garments_qty||0); 
            pi_qty  += parseFloat(size.pi_qty||0);
            pi_value += parseFloat(size.pi_value||0);
            pi_unit_consumption += parseFloat(size.pi_unit_consumption||0);
          });
          bk_item.pi_garments_qty = parseInt(bk_item.sizes.reduce((sum, size) => sum + (parseFloat(size.pi_garments_qty) || 0), 0));
          bk_item.pi_qty = parseInt(bk_item.sizes.reduce((sum, size) => sum + (parseFloat(size.pi_qty) || 0), 0));
          bk_item.pi_value = parseInt(bk_item.sizes.reduce((sum, size) => sum + (parseFloat(size.pi_value) || 0), 0));
          bk_item.pi_unit_consumption = bk_item.sizes.length > 0 ? parseInt(bk_item.sizes.filter(item => Number(item.pi_qty) > 0).reduce((sum, size) => sum + (parseFloat(size.pi_unit_consumption) || 0), 0))/bk_item.sizes.length : 0;
          bk_item.unit_price = parseFloat(bk_item.pi_qty) > 0 ? parseFloat(bk_item.pi_value/bk_item.pi_qty).toFixed(4) : 0;
          bk_item.price_variation = (parseFloat(bk_item.unit_price ||0) -  parseFloat(this.bookingItem.total_price ||0)).toFixed(4);
        });

        this.bookingItem.pi_garments_qty = parseInt(pi_garments_qty);
        this.bookingItem.pi_qty  = parseInt(pi_qty);
        this.bookingItem.pi_value        = parseFloat(pi_value).toFixed(2);
        this.bookingItem.unit_price        = parseInt(pi_qty) > 0 ? parseFloat(pi_value/pi_qty).toFixed(2) : 0;
        this.bookingItem._price_variation = (parseFloat(this.bookingItem.unit_price ||0) -  parseFloat(this.bookingItem.total_price ||0)).toFixed(4);
        this.bookingItem.pi_unit_consumption = this.bookingItem.pi_data.flatMap(item => item.sizes).filter(item => Number(item.pi_qty) > 0).length > 0 ? parseFloat(pi_unit_consumption/this.bookingItem.pi_data.flatMap(item => item.sizes).filter(item => Number(item.pi_qty) > 0).length).toFixed(4) : 0;
        this.error_msg = [];
        if (parseFloat(this.bookingItem.pi_unit_consumption) > parseFloat(this.bookingItem.booking_unit_consumption)) {
            this.error_msg.push("PI unit consumption must less than or equal to booking unit consumption!");
        } 
        if (parseFloat(this.bookingItem.pi_garments_qty) > parseFloat(this.bookingItem.booking_garments_qty)) {
            this.error_msg.push("Pi garments quantity must less than or equal to booking garments quantity!");
        } 
        if (parseFloat(this.bookingItem.pi_value) > parseFloat(this.bookingItem.booking_value)) {
            this.error_msg.push("PI value must less than or equal to booking value!");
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